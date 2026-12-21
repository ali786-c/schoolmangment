@extends('layouts.backend')

@section('page_title_breadcrumb')
    {{ _lang('QR Attendance') }}
@endsection

@section('content')
    <div class="container-fluid">
        <div class="card shadow-sm">
            <div class="card-header">
                <h4 class="mb-0">{{ _lang('QR Code Attendance Scanner') }}</h4>
            </div>

            <div class="card-body">
                <div class="row g-4 mb-4">
                    <div class="col-md-6">
                        <label class="form-label">{{ _lang('Class / Section') }}</label>
                        <select id="sectionSelect" class="form-select form-select-lg">
                            <option value="">{{ _lang('--Select Class / Section--') }}</option>
                            @foreach ($sections as $section)
                                <option value="{{ $section['section_id'] }}" data-class-id="{{ $section['class_id'] }}">
                                    {{ $section['class_name'] }} - {{ $section['section_name'] }}
                                </option>
                            @endforeach
                        </select>
                        @if (empty($sections))
                            <small class="text-danger">{{ _lang('You are not assigned as a subject or class teacher for any section yet.') }}</small>
                        @endif
                    </div>
                </div>

                <div id="scannerArea" class="row g-4 d-none">
                    {{-- CAMERA --}}
                    <div class="col-md-6">
                        <div class="card border">
                            <div class="card-header text-center">{{ _lang('Scan Student Smart Card') }}</div>
                            <div class="card-body">
                                <div id="reader"></div>
                                <button id="startCamera" class="btn btn-success w-100 mt-3">{{ _lang('Start Camera') }}</button>
                                <div id="cameraStatus" class="alert alert-info mt-3">{{ _lang('Tap Start Camera and allow camera permission.') }}</div>
                                <div id="cameraError" class="alert alert-danger mt-3 d-none"></div>
                                <button id="switchCamera" class="btn btn-dark w-100 mt-3">{{ _lang('Switch Camera') }}</button>
                            </div>
                        </div>
                    </div>

                    {{-- RESULT --}}
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-body text-center">
                                <h4 id="studentName">{{ _lang('Waiting for scan...') }}</h4>
                                <div id="resultMessage" class="mt-3"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <hr class="my-4">
                <div id="manualArea" class="row d-none">
                    <div class="col-md-9">
                        <input id="manualQR" class="form-control form-control-lg" placeholder="{{ _lang('Enter QR Code manually') }}">
                    </div>
                    <div class="col-md-3">
                        <button onclick="manualSubmit()" class="btn btn-primary btn-lg w-100">{{ _lang('Submit') }}</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        #reader {
            width: 100%;
        }

        #reader video {
            width: 100% !important;
            border-radius: 15px;
        }

        #reader__scan_region {
            min-height: 250px;
        }
    </style>

    <script src="{{ asset('assets/vendor/html5-qrcode/html5-qrcode.min.js') }}"></script>

    <script>
        let scanner = null;
        let cameras = [];
        let currentCameraIndex = 0;
        let isScanning = false;
        let processing = false;
        let cameraStarted = false;
        let cameraStarting = false;

        let selectedClassId = null;
        let selectedSectionId = null;

        document.getElementById('sectionSelect').addEventListener('change', function() {
            const option = this.options[this.selectedIndex];
            selectedSectionId = this.value || null;
            selectedClassId = option ? option.dataset.classId : null;

            const scannerArea = document.getElementById('scannerArea');
            const manualArea = document.getElementById('manualArea');

            if (selectedSectionId) {
                scannerArea.classList.remove('d-none');
                manualArea.classList.remove('d-none');
                if (!cameraStarted) {
                    setCameraStatus('Tap Start Camera and allow camera permission.');
                }
            } else {
                scannerArea.classList.add('d-none');
                manualArea.classList.add('d-none');
                stopScanner();
                cameraStarted = false;
                document.getElementById('startCamera').classList.remove('d-none');
            }
        });

        const scannerConfig = {
            fps: 12,
            qrbox: { width: 280, height: 280 },
            aspectRatio: 1.0
        };

        function setCameraStatus(message, type) {
            const el = document.getElementById('cameraStatus');
            el.className = 'alert alert-' + (type || 'info') + ' mt-3';
            el.textContent = message;
        }

        function showCameraError(message) {
            const el = document.getElementById('cameraError');
            el.textContent = message;
            el.classList.remove('d-none');
            const btn = document.getElementById('startCamera');
            btn.classList.remove('d-none');
            btn.disabled = false;
            btn.textContent = 'Start Camera';
        }

        function hideCameraError() {
            document.getElementById('cameraError').classList.add('d-none');
        }

        function describeCameraError(error) {
            const name = (error && error.name) ? error.name : '';
            const detail = (error && error.message) ? error.message : String(error || '');
            if (name === 'NotAllowedError' || name === 'SecurityError' || /permission|denied|not allowed/i.test(detail)) {
                return 'Camera permission was denied or blocked. Please allow camera access for this site in your browser settings, then tap Start Camera again.';
            }
            if (name === 'NotFoundError' || name === 'OverconstrainedError' || /no camera|not found|requested device/i.test(detail)) {
                return 'No camera was found on this device.';
            }
            if (name === 'NotReadableError' || /in use|busy|could not start/i.test(detail)) {
                return 'The camera is already in use by another app. Close that app and tap Start Camera again.';
            }
            return 'Camera could not be started. ' + (name ? name + ': ' : '') + detail;
        }

        // Ask for permission from the button click, then start the scanner.
        async function initScanner() {
            if (cameraStarting || isScanning) return;
            hideCameraError();

            if (!window.isSecureContext) {
                showCameraError('Camera needs a secure HTTPS page. Please open this page over HTTPS.');
                return;
            }
            if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                showCameraError('This browser does not support camera access. Please try Chrome or another modern browser.');
                return;
            }
            if (typeof Html5Qrcode === 'undefined') {
                showCameraError('QR scanner library could not be loaded. Please refresh the page.');
                return;
            }

            cameraStarting = true;
            const btn = document.getElementById('startCamera');
            btn.disabled = true;
            btn.textContent = 'Starting Camera...';
            setCameraStatus('Requesting camera permission. Please tap Allow when the browser asks.');

            try {
                const stream = await navigator.mediaDevices.getUserMedia({
                    video: { facingMode: { ideal: 'environment' } },
                    audio: false
                });
                stream.getTracks().forEach(track => track.stop());
            } catch (error) {
                cameraStarting = false;
                setCameraStatus('Camera is off.');
                showCameraError(describeCameraError(error));
                return;
            }

            try {
                cameras = await Html5Qrcode.getCameras();
            } catch (error) {
                cameras = [];
            }

            if (!cameras.length) {
                cameraStarting = false;
                setCameraStatus('Camera is off.');
                showCameraError('No camera was found on this device.');
                return;
            }

            let backIndex = cameras.findIndex(camera =>
                /back|rear|environment/i.test(camera.label || '')
            );
            currentCameraIndex = backIndex >= 0 ? backIndex : 0;

            // Start with the back camera where the device has one.
            startScanner({ facingMode: 'environment' }, true);
        }

        function startScanner(cameraIdOrConfig, isFirstStart) {
            if (scanner) {
                try { scanner.clear(); } catch (e) {}
            }

            scanner = new Html5Qrcode("reader");
            scanner.start(
                cameraIdOrConfig,
                scannerConfig,
                function(decodedText) {
                    if (processing) return;
                    processing = true;
                    submitAttendance(decodedText);
                },
                function(error) {}
            ).then(() => {
                isScanning = true;
                cameraStarted = true;
                cameraStarting = false;
                hideCameraError();
                document.getElementById('startCamera').classList.add('d-none');
                setCameraStatus('Camera is on. Point it at the student smart card QR code.', 'success');
            }).catch((error) => {
                // Back camera constraint failed: fall back to the picked camera id once.
                if (isFirstStart && cameras.length) {
                    startScanner(cameras[currentCameraIndex].id, false);
                    return;
                }
                isScanning = false;
                cameraStarting = false;
                setCameraStatus('Camera is off.');
                showCameraError(describeCameraError(error));
            });
        }

        async function stopScanner() {
            if (scanner && isScanning) {
                try { await scanner.stop(); } catch (e) {}
                isScanning = false;
            }
        }

        document.getElementById('startCamera').onclick = function() {
            initScanner();
        };

        document.getElementById('switchCamera').onclick = async function() {
            if (!cameraStarted) {
                setCameraStatus('Start the camera first, then switch.', 'warning');
                return;
            }
            if (cameras.length < 2) {
                setCameraStatus('Only one camera was found on this device, so there is nothing to switch to.', 'warning');
                return;
            }
            await stopScanner();
            currentCameraIndex++;
            if (currentCameraIndex >= cameras.length) currentCameraIndex = 0;
            hideCameraError();
            setCameraStatus('Switching camera...');
            startScanner(cameras[currentCameraIndex].id, false);
        };

        function restartScannerAfterScan() {
            if (!cameraStarted || !cameras.length) return;
            const camera = cameras[currentCameraIndex] || cameras[0];
            startScanner(camera.id, false);
        }

        async function submitAttendance(qr) {
            await stopScanner();
            fetch("{{ url('teacher/qr-attendance/scan') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({
                    qr_code: qr,
                    class_id: selectedClassId,
                    section_id: selectedSectionId
                })
            })
                .then(async response => {
                    let data = await response.json();
                    if (response.status === 422 && data.errors) {
                        showMessage(Object.values(data.errors).flat().join("<br>"), "danger");
                    } else if (data.status) {
                        document.getElementById('studentName').innerHTML = `<span class="text-success">✓ ${data.message}</span>`;
                        showMessage(data.message, "success");
                        playSuccess();
                    } else {
                        showMessage(data.message ?? "Something went wrong", "danger");
                    }
                })
                .catch(() => {
                    showMessage("Server error", "danger");
                })
                .finally(() => {
                    processing = false;
                    setTimeout(() => {
                        if (selectedSectionId) restartScannerAfterScan();
                    }, 1500);
                });
        }

        function showMessage(message, type) {
            document.getElementById('resultMessage').innerHTML = `<div class="alert alert-${type}">${message}</div>`;
        }

        function manualSubmit() {
            let qr = document.getElementById('manualQR').value.trim();
            if (qr) {
                submitAttendance(qr);
                document.getElementById('manualQR').value = '';
            }
        }

        function playSuccess() {
            let audio = new Audio("https://actions.google.com/sounds/v1/alarms/beep_short.ogg");
            audio.play();
        }
    </script>
@endsection
