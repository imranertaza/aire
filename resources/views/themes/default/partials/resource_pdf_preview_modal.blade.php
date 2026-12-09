<div class="modal fade" id="resourcePdfPreviewModal" tabindex="-1"
    aria-labelledby="resourcePdfPreviewTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl modal-fullscreen-md-down">
        <div class="modal-content border-0 rounded-3 overflow-hidden shadow-lg">
            <div class="modal-header bg-dark text-white py-2">
                <div class="min-w-0">
                    <h5 class="modal-title fs-6 text-truncate mb-0" id="resourcePdfPreviewTitle">PDF Preview</h5>
                    <small class="text-white-50">PDF document</small>
                </div>
                <div class="d-flex align-items-center gap-2 ms-3">
                    <a href="#" id="resourcePdfPreviewDownload" class="btn btn-primary btn-sm"
                        target="_blank" rel="noopener">
                        <i class="bi bi-download me-1"></i>Download
                    </a>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close preview"></button>
                </div>
            </div>
            <div class="modal-body p-0 bg-dark">
                <iframe id="resourcePdfPreviewFrame" src="about:blank" title="PDF document preview"
                    class="d-block w-100 border-0" style="height: min(78vh, 900px); min-height: 420px;">
                    <p class="text-white p-4">Your browser cannot display this PDF.
                        <a id="resourcePdfPreviewFallback" href="#" class="text-white">Open or download it</a>.
                    </p>
                </iframe>
            </div>
        </div>
    </div>
</div>

@once
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const modalElement = document.getElementById('resourcePdfPreviewModal');
            const previewFrame = document.getElementById('resourcePdfPreviewFrame');
            const titleElement = document.getElementById('resourcePdfPreviewTitle');
            const downloadLink = document.getElementById('resourcePdfPreviewDownload');
            const fallbackLink = document.getElementById('resourcePdfPreviewFallback');

            if (!modalElement || !previewFrame || !window.bootstrap?.Modal) return;

            document.addEventListener('click', function(event) {
                const trigger = event.target.closest('.js-pdf-preview-trigger');
                if (!trigger) return;

                event.preventDefault();
                const previewUrl = trigger.dataset.previewUrl;
                const downloadUrl = trigger.dataset.previewDownload;
                if (!previewUrl || !downloadUrl) return;

                titleElement.textContent = trigger.dataset.previewTitle || 'PDF Preview';
                downloadLink.href = downloadUrl;
                if (fallbackLink) fallbackLink.href = downloadUrl;
                previewFrame.src = previewUrl;
                window.bootstrap.Modal.getOrCreateInstance(modalElement).show();
            });

            modalElement.addEventListener('hidden.bs.modal', function() {
                previewFrame.src = 'about:blank';
            });
        });
    </script>
@endonce
