# Hidden Menu Options — Complete Guide to Re-enable

> **ZedgeHost School ERP** · Developed by **ZedgeHost**
> This guide is maintained by ZedgeHost. If you hide or restore an option,
> update this file in the same commit.

Last updated: 15 December 2026

## Rule used everywhere

- Nothing was deleted. Every hidden option is only wrapped in a Blade comment
  (`{{-- ... --}}`).
- The original code is still inside the file, right where it was.
- To find a hidden option later, open the file and search for `Hidden from`.
- To re-enable: delete only the `{{-- ... --}}` wrapper lines around that
  block, save, then run `php artisan view:clear`.
- Routes, controllers, module pages and database settings were NOT touched.
  Direct URLs of these modules still work exactly as before.

## The 8 hidden modules

1. Google Meet
2. Zoom
3. Transport Management
4. Inventory
5. Hostel Management
6. WhatsApp
7. SMS Module
8. Library Management

## Summary table

| Module | Admin menu | Staff menu | Student menu | Teacher menu | Parent menu | Public website | System Settings page |
| --- | --- | --- | --- | --- | --- | --- | --- |
| Google Meet | Hidden | Hidden | Hidden | Hidden | No option existed | No option existed | Hidden (tab + pane) |
| Transport Management | Hidden | Hidden | No option existed | No option existed | No option existed | No option existed | No option existed |
| Inventory | Hidden | Hidden | No option existed | No option existed | No option existed | No option existed | No option existed |
| Hostel Management | Hidden | Hidden | Hidden (My Hostel) | No option existed | No option existed | No option existed | No option existed |
| WhatsApp | Hidden | Hidden | No option existed | No option existed | No option existed | Hidden (icons) | Hidden (link field) |
| SMS Module | Hidden | Hidden | No option existed | No option existed | No option existed | No option existed | Hidden (tab + pane) |
| Library Management | Hidden | Hidden | Hidden (Library History) | No option existed | Hidden (Library) | No option existed | No option existed |
| Zoom | No option existed | No option existed | Hidden (Zoom Meeting) | Hidden (Zoom Meeting) | No option existed | No option existed | Hidden (tab + pane) |

How Staff works: Staff has no separate sidebar file.
`resources/views/layouts/backend.blade.php` shows the Admin sidebar
(`resources/views/layouts/menus/sidebar.blade.php`) for every user type
except Teacher, Student and Parent. So hiding in the Admin sidebar hides
the same options for Staff too.

---

## 1. Admin + Staff menu

File: `resources/views/layouts/menus/sidebar.blade.php`
Lines: 1144-1152

What it looks like now:

```blade
{{-- Hidden from Admin menu (code kept, do not delete): @include('layouts.menus.partials.whatsapp_module') --}}

{{-- Hidden from Admin menu (code kept, do not delete): @include('layouts.menus.partials.hostel') --}}

{{-- Hidden from Admin menu (code kept, do not delete): @include('layouts.menus.partials.inventory') --}}

{{-- Hidden from Admin menu (code kept, do not delete): @include('layouts.menus.partials.transport') --}}

{{-- Hidden from Admin menu (code kept, do not delete): @include('layouts.menus.partials.google_meet') --}}
```

Hidden options:

| Module | Line | Marker text |
| --- | --- | --- |
| WhatsApp | 1144 | `Hidden from Admin menu` + `@include('layouts.menus.partials.whatsapp_module')` |
| Hostel Management | 1146 | `Hidden from Admin menu` + `@include('layouts.menus.partials.hostel')` |
| Inventory | 1148 | `Hidden from Admin menu` + `@include('layouts.menus.partials.inventory')` |
| Transport Management | 1150 | `Hidden from Admin menu` + `@include('layouts.menus.partials.transport')` |
| Google Meet | 1152 | `Hidden from Admin menu` + `@include('layouts.menus.partials.google_meet')` |

Re-enable one module (example: Transport):

1. Open `resources/views/layouts/menus/sidebar.blade.php`.
2. Go to the line with `partials.transport`.
3. Remove `{{--` from the start and `--}}` from the end of that line.
   The line becomes: `@include('layouts.menus.partials.transport')`
4. Save the file.
5. Run `php artisan view:clear`.
6. Refresh the panel. Transport Management is back in the Admin and Staff
   menus.

The 5 partial files were NOT changed and are still present:

- `resources/views/layouts/menus/partials/whatsapp_module.blade.php`
- `resources/views/layouts/menus/partials/hostel.blade.php`
- `resources/views/layouts/menus/partials/inventory.blade.php`
- `resources/views/layouts/menus/partials/transport.blade.php`
- `resources/views/layouts/menus/partials/google_meet.blade.php`

### 1a. Library Management include (line 406)

```blade
{{-- Hidden from Admin menu (code kept, do not delete — see docs/HIDDEN_MENU_OPTIONS.md): @include('layouts.menus.partials.library_module') --}}
```

Re-enable: remove `{{--` from the start and `--}}` from the end of that
line. The partial file
`resources/views/layouts/menus/partials/library_module.blade.php` was NOT
changed.

### 1b. SMS Module block (lines 622-765)

The whole SMS Module menu block (SMS Template, Phone Book Category, Phone
Book, SMS Sent, Exam Result SMS, Purchase SMS, SMS Report) is wrapped in
one Blade comment that starts with
`{{-- Hidden from Admin menu (code kept, do not delete — see docs/HIDDEN_MENU_OPTIONS.md):`
just before the line
`@if ($user->can('sms_notifications_templates') || ...` and ends with `--}}`
right after the block's closing `@endif` (after the SMS Report item).

Re-enable: remove the `{{-- Hidden from Admin menu ...` opening line and
the closing `--}}` line. Also do step 6e below, otherwise the SMS settings
tab stays hidden. Save, run `php artisan view:clear`.

---

## 2. Student menu

File: `resources/views/layouts/menus/student_sidebar.blade.php`

### 2a. Google Meet (lines 63-77)

The whole menu block is wrapped like this:

```blade
{{-- Hidden from Student menu (code kept, do not delete):
<div class="menu-item">
    ...
    <a ... href="{{ url('student/google-meet') }}">
        ...
        <span class="menu-title">{{ _lang('Google Meet') }}</span>
    </a>
</div>
--}}
```

Re-enable: remove the first line `{{-- Hidden from Student menu ...` and the
closing `--}}` line. Save, run `php artisan view:clear`.

### 2b. My Hostel (lines 79-93)

Same method. The block links to `url('student/hostel')` and shows
`{{ _lang('My Hostel') }}`.

Re-enable: remove the `{{-- Hidden from Student menu ...` opening line and
the closing `--}}` line. Save, run `php artisan view:clear`.

### 2c. Library History (lines 272-295)

Same method. The block links to `url('student/library-history')` and shows
`{{ _lang('Library History') }}`.

Re-enable: remove the `{{-- Hidden from Student menu ...` opening line and
the closing `--}}` line. Save, run `php artisan view:clear`.

### 2d. Zoom Meeting (lines 40-62)

Same method. The block links to `url('student/zoom')` and shows
`{{ _lang('Zoom Meeting') }}`.

Re-enable: remove the `{{-- Hidden from Student menu ...` opening line and
the closing `--}}` line. Save, run `php artisan view:clear`.

---

## 3. Teacher menu

File: `resources/views/layouts/menus/teacher_sidebar.blade.php`
Lines: 150-164

The Google Meet block (link: `route('google-meet.index')`) is wrapped like
this:

```blade
{{-- Hidden from Teacher menu (code kept, do not delete):
<div class="menu-item">
    ...
    <a ... href="{{ route('google-meet.index') }}">
        ...
        <span class="menu-title">{{ _lang('Google Meet') }}</span>
    </a>
</div>
--}}
```

Re-enable: remove the `{{-- Hidden from Teacher menu ...` opening line and
the closing `--}}` line. Save, run `php artisan view:clear`.

### 3b. Zoom Meeting (lines 127-149)

Same method. The block links to `route('zoom.index')` and shows
`{{ _lang('Zoom Meeting') }}`.

Re-enable: remove the `{{-- Hidden from Teacher menu ...` opening line and
the closing `--}}` line. Save, run `php artisan view:clear`.

File: `resources/views/layouts/menus/parent_sidebar.blade.php`

### 4a. Library (lines 101-109)

The Library block (link: `route('parent.library')`, title
`{{ _lang('Library') }}`) is wrapped like this:

```blade
{{-- Hidden from Parent menu (code kept, do not delete — see docs/HIDDEN_MENU_OPTIONS.md):
<div class="menu-item">
    <a class="menu-link {{ request()->routeIs('parent.library') ? 'active' : '' }}"
        href="{{ route('parent.library') }}">
        <span class="menu-icon"><i class="fa-solid fa-book-open-reader fs-2"></i></span>
        <span class="menu-title">{{ _lang('Library') }}</span>
    </a>
</div>
--}}
```

Re-enable: remove the `{{-- Hidden from Parent menu ...` opening line and
the closing `--}}` line. Save, run `php artisan view:clear`.

Note: there are no Google Meet, Zoom, Transport, Inventory, Hostel,
WhatsApp or SMS options in this menu. Only Library was hidden here.

---

## 5. Notification dropdown (WhatsApp options)

File: `resources/views/partials/notify-channel.blade.php`
Lines: 14-17 (inside the `Send Notification` select box)

What it looks like now:

```blade
<option value="sms" @selected($selectedChannel === 'sms')>{{ _lang('SMS') }}</option>
{{-- Hidden WhatsApp options (code kept, do not delete — see docs/HIDDEN_MENU_OPTIONS.md):
<option value="whatsapp" @selected($selectedChannel === 'whatsapp')>{{ _lang('WhatsApp') }}</option>
<option value="both" @selected($selectedChannel === 'both')>{{ _lang('SMS + WhatsApp') }}</option>
--}}
```

Effect: the dropdown now shows only "Do not send" and "SMS".

Re-enable: remove the `{{-- Hidden WhatsApp options ...` line and the
closing `--}}` line. Save, run `php artisan view:clear`.

Note: the visible "SMS" option in this dropdown is a notification choice
used on other pages (for example fee/invoice forms). It is not the SMS
Module menu, so it stays visible.

---

## 6. System Settings page — /administration/general_settings

Page file: `Modules/SystemConfiguration/resources/views/general_settings/settings.blade.php`
(Teens: General, Email, SMS, Social Media, Zoom, Google Meet, Appearance)

### 6a. Google Meet tab link (lines 53-59)

What it looks like now:

```blade
{{-- Hidden from System Settings tabs (code kept, do not delete — see docs/HIDDEN_MENU_OPTIONS.md):
<li class="nav-item">
    <a class="nav-link" data-bs-toggle="tab" href="#googleMeet">
        {{ _lang('Google Meet') }}
    </a>
</li>
--}}
```

Re-enable: remove the `{{-- Hidden from System Settings tabs ...` line and
the closing `--}}` line. Also do step 6b, otherwise the tab will be empty.

### 6b. Google Meet settings pane include (lines 80-82)

What it looks like now:

```blade
{{-- Hidden from System Settings tabs (code kept, do not delete — see docs/HIDDEN_MENU_OPTIONS.md):
@include('systemconfiguration::general_settings.google_meet')
--}}
```

Re-enable: remove the `{{-- Hidden from System Settings tabs ...` line and
the closing `--}}` line. Save, run `php artisan view:clear`.

The pane file itself was NOT changed:
`Modules/SystemConfiguration/resources/views/general_settings/google_meet.blade.php`
(Enable Google Meet switch, Client ID, Client Secret, Connect Google
Account, Test Connection, etc. — all still there).

### 6c. WhatsApp link field in Social Media tab (lines 47-54)

File: `Modules/SystemConfiguration/resources/views/general_settings/social_media.blade.php`

What it looks like now:

```blade
{{-- Hidden from Social Media settings (code kept, do not delete — see docs/HIDDEN_MENU_OPTIONS.md):
<div class="col-lg-6">
    <div class="form-group">
        <label class="control-label my-2">{{ _lang('What`s App Link') }}</label>
        <textarea class="form-control" name="whats_app_link">{{ get_option('whats_app_link') }}</textarea>
    </div>
</div>
--}}
```

Re-enable: remove the `{{-- Hidden from Social Media settings ...` line and
the closing `--}}` line. Save, run `php artisan view:clear`.

Note: the saved value `whats_app_link` in the database was not changed.
Only the field on this page is hidden.

### 6d. Things on this page that were checked and KEPT visible

These are NOT part of the 5 modules, so they stay visible:

| Field | File | Why kept |
| --- | --- | --- |
| Google Map, On Google Map | `social_media.blade.php` lines 15-24 | Location map, not Google Meet module |
| Google Plus Link | `social_media.blade.php` lines 34-36 | Old social link field, not a module |
| Google Analytics 4 ID | `general.blade.php` lines 89-94 | Website analytics, not Google Meet module |
| Google Tag Manager ID | `general.blade.php` lines 97-102 | Website tags, not Google Meet module |
| Help text "...parent WhatsApp notification" | `general.blade.php` line 160 | Only a help sentence under the Attendance OUT field. It is not a link or option. The Attendance OUT field itself is a working attendance setting, so it stays. |

The SMS tab on this page has no WhatsApp fields. It only has SMS gateway
settings (Twilio, Bulk SMS BD, MimSMS, Infobip, Clickatell, MessageBird).
Nothing was hidden there.

### 6e. SMS tab link and pane include

Tab link (lines 33-39 of `settings.blade.php`):

```blade
{{-- Hidden from System Settings tabs (code kept, do not delete — see docs/HIDDEN_MENU_OPTIONS.md):
<li class="nav-item">
    <a class="nav-link" data-bs-toggle="tab" href="#sms">
        {{ _lang('SMS') }}
    </a>
</li>
--}}
```

Pane include (in the tab-content area):

```blade
{{-- Hidden from System Settings tabs (code kept, do not delete — see docs/HIDDEN_MENU_OPTIONS.md):
@include('systemconfiguration::general_settings.sms')
--}}
```

Re-enable: remove both `{{-- Hidden from System Settings tabs ...` opening
lines and both closing `--}}` lines. Save, run `php artisan view:clear`.
The pane file `general_settings/sms.blade.php` was NOT changed, and the
saved SMS gateway settings in the database were not changed. Note: the "SMS" option inside the notification dropdown (section 5) stays visible —
it is a notification choice on other pages, not the SMS Module menu. Hide
or restore it separately if needed.

### 6f. Zoom tab link and pane include

Tab link (lines 48-55 of `settings.blade.php`; link at line 50):

```blade
{{-- Hidden from System Settings tabs (code kept, do not delete — see docs/HIDDEN_MENU_OPTIONS.md):
<li class="nav-item">
    <a class="nav-link" data-bs-toggle="tab" href="#zoom">
        {{ _lang('Zoom') }}
    </a>
</li>
--}}
```

Pane include (lines 84-86; include at line 85):

```blade
{{-- Hidden from System Settings tabs (code kept, do not delete — see docs/HIDDEN_MENU_OPTIONS.md):
@include('systemconfiguration::general_settings.zoom')
--}}
```

Re-enable: remove both `{{-- Hidden from System Settings tabs ...` opening
lines and both closing `--}}` lines. Save, run `php artisan view:clear`.
The pane file `general_settings/zoom.blade.php` was NOT changed, and the
saved Zoom settings in the database were not changed.

Verified on the served page 14 December 2026: after `php artisan view:clear`,
logging in and fetching `/administration/general_settings` returned HTTP 200
with zero occurrences of `Zoom`, `href="#zoom"`, or `id="zoom"`. The tabs
General, Email, Social Media, and Appearance are still present. No Zoom
code was deleted; `git diff` shows only added `{{-- ... --}}` wrapper lines.

---

## 7. Public website theme (WhatsApp icon)

### 7a. Header top bar icon

File: `resources/views/themes/theme-one/partials/header.blade.php`
Lines: 44-51

```blade
{{-- Hidden from public theme (code kept, do not delete — see docs/HIDDEN_MENU_OPTIONS.md):
@if (!empty($settings['whats_app_link']))
    <a href="{{ $settings['whats_app_link'] }}" target="_blank" rel="noopener" aria-label="WhatsApp">
        <i class="fa-brands fa-whatsapp"></i>
    </a>
@endif
--}}
```

### 7b. Footer social icon

File: `resources/views/themes/theme-one/partials/footer.blade.php`
Lines: 33-39

```blade
{{-- Hidden from public theme (code kept, do not delete — see docs/HIDDEN_MENU_OPTIONS.md):
@if (!empty($settings['whats_app_link']))
    <a href="{{ $settings['whats_app_link'] }}" target="_blank" rel="noopener" aria-label="WhatsApp">
        <i class="fa-brands fa-whatsapp"></i>
    </a>
@endif
--}}
```

### 7c. Floating WhatsApp chat button

File: `resources/views/themes/theme-one/partials/footer.blade.php`
Lines: 137-145

```blade
{{-- Hidden from public theme (code kept, do not delete — see docs/HIDDEN_MENU_OPTIONS.md):
@if (!empty($settings['whats_app_link']))
    <a href="{{ $settings['whats_app_link'] }}" class="whatsapp-fab" target="_blank" rel="noopener"
        aria-label="Chat on WhatsApp">
        <i class="fa-brands fa-whatsapp"></i>
    </a>
@endif
--}}
```

### 7d. Theme-two footer WhatsApp button

File: `resources/views/themes/theme-two/our-page.blade.php`
Lines: 768-775

```blade
{{-- Hidden from public theme (code kept, do not delete — see docs/HIDDEN_MENU_OPTIONS.md):
@if (!empty($settings['whats_app_link']))
    <a href="{{ $settings['whats_app_link'] }}" target="_blank"
        class="primary-bg px-4 py-2 rounded-lg">
        WhatsApp
    </a>
@endif
--}}
```

Re-enable any item above: remove the `{{-- Hidden from public theme ...`
opening line and the closing `--}}` line. Save, run
`php artisan view:clear`. The icon returns whenever a WhatsApp link is set
in Social Media settings (step 6c).

Also checked and kept: the admission form text "transport needs ..."
(`resources/views/themes/theme-one/pages/admission_form.blade.php` line 178).
It is only placeholder text in a message box, not a link or menu option.

---

## 8. Final sweep result (checked 14 December 2026)

A full search for `google-meet`, `hostel`, `inventory`, `transport`,
`whatsapp`, `sms`, `zoom` and `library` links was run over: all sidebars,
backend layout/header, dashboards, dropdown partials, System Settings
page, and both public themes.

Checked and found clean (nothing to hide):

- Dashboards (`resources/views/backend/dashboard/*`): no SMS or Library
  links exist there.
- Public themes (`resources/views/themes/...`): no SMS or Library links.
- Teacher sidebar: no SMS or Library options existed.
- Installer page text "Notifications & SMS Module"
  (`resources/views/install/installation.blade.php` line 20): this is only
  feature-list text on the install wizard, not a menu entry. Left as-is.

After the hiding above, every remaining match is one of these 3 kinds:

1. Inside a Blade comment listed in this guide, or
2. Inside the unchanged Admin partial files in
   `resources/views/layouts/menus/partials/`, or
3. Inside the modules' own pages, for example:
   - `Modules/Transport/resources/views/...`
   - `Modules/Hostel/resources/views/...`
   - `Modules/Inventory/resources/views/...`
   - `Modules/Academic/resources/views/google_meet/...`
   - `Modules/Academic/resources/views/whats_app_settings/...`,
     `whats_app_templates/...`, `whats_app_logs/...`
   - `Modules/SMS/resources/views/...` (SMS Template, Phone Book,
     SMS Sent, Purchase SMS, SMS Report pages)
   - Library module pages and `Modules/SystemConfiguration/resources/views/general_settings/sms.blade.php`
   - Zoom module pages (`Modules/Zoom/...`) and
     `Modules/SystemConfiguration/resources/views/general_settings/zoom.blade.php`

Kind 3 pages are the modules' own working pages. They are reachable only
when a menu entry above is re-enabled, or by direct URL (which still works,
by design).

## How to re-enable ANY hidden option (short steps)

1. Open the file from this guide.
2. Search the file for `Hidden`.
3. Remove the `{{--` ... `--}}` wrapper around that block.
   - One-line type (Admin sidebar): remove `{{--` at the start and `--}}`
     at the end of the same line.
   - Block type (Student, Teacher, System Settings, themes): remove the
     first line and the last `--}}` line of the block.
4. Save the file.
5. Run: `php artisan view:clear`
6. Refresh the page. The option is back.

## Safety rules

- Do NOT delete the commented blocks, partial files, modules, routes or
  controllers. Hide-only is the whole point, so a future restore is one
  small edit.
- If you re-enable, test that one menu/page, then stop. No other file needs
  a change.
