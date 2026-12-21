{{-- System-wide class -> section -> group cascading dropdowns.
     Delegated change handling so modal / AJAX-loaded / Select2 forms all work,
     including legacy onchange="getData(...)" forms (neutralised on init). --}}
<script>
(function () {
    if (window.__classSectionCascadeInitialized) return;
    window.__classSectionCascadeInitialized = true;

    var sectionUrl = @json(url('sections-section-group-wise'));
    var groupUrl = @json(url('groups-class-section-wise'));
    var csrf = @json(csrf_token());
    var selectClassFirst = @json(_lang('Select Class First'));
    var selectSectionFirst = @json(_lang('Select Section First'));
    var unableSections = @json(_lang('Unable to load sections'));
    var unableGroups = @json(_lang('Unable to load groups'));
    var lastClassSelect = null;

    var CLASS_NAMES = ['class_id', 'class', 'migrate_class_id'];
    var SECTION_FOR = { class_id: 'section_id', 'class': 'section', migrate_class_id: 'migrate_section_id' };

    function isClassSelect(el) {
        return el && el.tagName === 'SELECT' && CLASS_NAMES.indexOf(el.name) !== -1
            && !el.closest('#kt_app_header') && !el.classList.contains('select_class')
            && el.dataset.noSectionCascade !== '1';
    }

    function findPair(classSelect, selector) {
        var node = classSelect;
        while (node && node !== document.body) {
            node = node.parentElement;
            if (!node) break;
            var found = node.querySelector(selector);
            if (found) return found;
            if (node.tagName === 'FORM' || node.classList.contains('modal')) break;
        }
        return null;
    }

    function sectionSelectFor(classSelect) {
        if (classSelect.id === 'class_id_select') {
            var byId = findPair(classSelect, '#section_id_select');
            if (byId) return byId;
        }
        var name = SECTION_FOR[classSelect.name] || 'section_id';
        return findPair(classSelect, 'select[name="' + name + '"]')
            || findPair(classSelect, 'select[name="section_id"]')
            || findPair(classSelect, '#section_id');
    }

    function groupSelectFor(classSelect) {
        if (classSelect.id === 'class_id_select') {
            var byId = findPair(classSelect, '#group_id_select');
            if (byId) return byId;
        }
        return findPair(classSelect, 'select[name="group_id"]')
            || findPair(classSelect, 'select[name="group"]');
    }

    function refreshSelect2(select) {
        if (!select || !window.jQuery) return;
        var $select = window.jQuery(select);
        if ($select.data('select2')) {
            var opts = { dir: document.body.getAttribute('direction') };
            if (select.getAttribute('data-hide-search') === 'true') opts.minimumResultsForSearch = Infinity;
            $select.select2('destroy');
            $select.select2(opts);
        }
        $select.trigger('change.select2');
    }

    function selectedValue(select) {
        if (!select) return '';
        return select.dataset.selected || select.getAttribute('data-selected') || select.value || '';
    }

    function loadGroups(classSelect, sectionId, selectedGroup) {
        var groupSelect = groupSelectFor(classSelect);
        if (!groupSelect || groupSelect.name === 'group') return; // static group list, not class-wise
        if (!classSelect.value) {
            groupSelect.innerHTML = '<option value="">' + selectClassFirst + '</option>';
            refreshSelect2(groupSelect);
            return;
        }
        var params = new URLSearchParams({ class_id: classSelect.value, section_id: sectionId || '', selected_group_id: selectedGroup || '' });
        fetch(groupUrl + '?' + params.toString(), { headers: { 'Accept': 'text/html', 'X-Requested-With': 'XMLHttpRequest' } })
            .then(function (r) { if (!r.ok) throw new Error(r.status); return r.text(); })
            .then(function (html) { groupSelect.innerHTML = html; refreshSelect2(groupSelect); })
            .catch(function () { groupSelect.innerHTML = '<option value="">' + unableGroups + '</option>'; refreshSelect2(groupSelect); });
    }

    function loadSections(classSelect, selectedSection) {
        var sectionSelect = sectionSelectFor(classSelect);
        if (!sectionSelect) return;
        var groupSelect = groupSelectFor(classSelect);
        if (!classSelect.value) {
            sectionSelect.innerHTML = '<option value="">' + selectClassFirst + '</option>';
            if (groupSelect && groupSelect.name === 'group_id') groupSelect.innerHTML = '<option value="">' + selectSectionFirst + '</option>';
            refreshSelect2(sectionSelect); refreshSelect2(groupSelect);
            return;
        }
        sectionSelect.disabled = true;
        fetch(sectionUrl, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'text/html', 'X-CSRF-TOKEN': csrf, 'X-Requested-With': 'XMLHttpRequest' },
            body: JSON.stringify({ class_id: classSelect.value, selected_section_id: selectedSection || '' })
        })
            .then(function (r) { if (!r.ok) throw new Error(r.status); return r.text(); })
            .then(function (html) {
                sectionSelect.innerHTML = html;
                sectionSelect.disabled = false;
                if (selectedSection) sectionSelect.value = selectedSection;
                refreshSelect2(sectionSelect);
                loadGroups(classSelect, sectionSelect.value, selectedValue(groupSelect));
            })
            .catch(function () {
                sectionSelect.innerHTML = '<option value="">' + unableSections + '</option>';
                sectionSelect.disabled = false;
                refreshSelect2(sectionSelect);
            });
    }

    function prepare(classSelect) {
        if (!isClassSelect(classSelect) || classSelect.dataset.sectionCascadeReady === '1') return;
        classSelect.dataset.sectionCascadeReady = '1';
        var onchange = classSelect.getAttribute('onchange') || '';
        if (/getData\s*\(/.test(onchange)) classSelect.removeAttribute('onchange');
        if (classSelect.value) {
            loadSections(classSelect, selectedValue(sectionSelectFor(classSelect)));
        }
    }

    function initAll(root) {
        (root || document).querySelectorAll('select[name="class_id"], select[name="class"], select[name="migrate_class_id"]').forEach(prepare);
    }

    document.addEventListener('change', function (event) {
        var el = event.target;
        if (isClassSelect(el)) {
            lastClassSelect = el;
            prepare(el);
            loadSections(el, '');
        } else if (el && el.tagName === 'SELECT' && (el.name === 'section_id' || el.name === 'section') && lastClassSelect) {
            loadGroups(lastClassSelect, el.value, '');
        }
    });

    window.getData = function (classId) {
        var classSelect = lastClassSelect || document.querySelector('select[name="class_id"]');
        if (!classSelect) return;
        if (classId !== undefined && classId !== null && classId !== '') classSelect.value = classId;
        loadSections(classSelect, '');
    };

    window.loadClassSections = function (classSelect, selectedSection) {
        if (typeof classSelect === 'string' || typeof classSelect === 'number') {
            var el = document.getElementById('class_id_select');
            if (el) loadSections(el, classSelect);
            return;
        }
        if (classSelect) loadSections(classSelect, selectedSection || '');
    };

    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', function () { initAll(); });
    else initAll();

    new MutationObserver(function (mutations) {
        mutations.forEach(function (m) {
            m.addedNodes.forEach(function (node) {
                if (node.nodeType === 1) initAll(node);
            });
        });
    }).observe(document.body, { childList: true, subtree: true });
})();
</script>
