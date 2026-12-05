
<div class="modal fade" id="deleteBookModal" tabindex="-1"
    aria-labelledby="deleteBookLabel" aria-hidden="true">

    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h1 class="modal-title fw-bold fs-4" id="deleteBookLabel" style="color: #2986cc;">Delete Book</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form id="deleteBookForm" action="#" method="POST">
                @csrf
                @method('DELETE')

                <div class="modal-body">
                    <div class="d-flex flex-column align-items-center gap-3 py-3">
                        <i class="bi bi-exclamation-triangle-fill fs-1" style="color: #dc3545;"></i>

                        <p class="mb-0 text-center">
                            Are you sure you want to delete this book?
                        </p>
                    </div>
                </div>

                <div class="modal-footer border-top">
                    <button type="submit" class="btn btn-danger" id="confirmDeleteBook" disabled>
                        Delete
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

@push('scripts')
<script>
    (() => {
        const modal = document.getElementById('deleteBookModal');
        const form = document.getElementById('deleteBookForm');
        const deleteButton = document.getElementById('confirmDeleteBook');

        let deleteUrl = null;

        modal.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;

            deleteUrl = button?.dataset.deleteUrl ?? null;

            form.action = deleteUrl ?? '#';
            deleteButton.disabled = !deleteUrl;
        });

        modal.addEventListener('hidden.bs.modal', function() {
            deleteUrl = null;
            form.action = '#';
            deleteButton.disabled = true;
        });

        form.addEventListener('submit', function(event) {
            if (!deleteUrl || deleteButton.disabled) {
                event.preventDefault();
                return;
            }

            deleteButton.disabled = true;
        });
    })();
</script>
@endpush
