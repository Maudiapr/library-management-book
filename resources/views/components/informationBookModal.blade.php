
<div class="modal fade" id="bookDetailModal" tabindex="-1" aria-labelledby="bookDetailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="bookDetailModalLabel">Book Information</h5>
            </div>

            <div class="modal-body">
                <div class="alert alert-danger d-none" id="detailBookError"></div>

                <div class="d-flex flex-column gap-3">

                    <div>
                        <small class="text-secondary">Book Title</small>
                        <h5 class="fw-bold mb-0" id="detailTitle">-</h5>
                    </div>

                    <hr class="my-0">

                    <div class="row">
                        <div class="col-6">
                            <small class="text-secondary">Author</small>
                            <p class="fw-semibold mb-0" id="detailAuthor">-</p>
                        </div>

                        <div class="col-6">
                            <small class="text-secondary">Category</small>
                            <p class="fw-semibold mb-0" id="detailCategory">-</p>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-6">
                            <small class="text-secondary">Publisher</small>
                            <p class="fw-semibold mb-0" id="detailPublisher">-</p>
                        </div>

                        <div class="col-6">
                            <small class="text-secondary">ISBN</small>
                            <p class="fw-semibold mb-0" id="detailIsbn">-</p>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-6">
                            <small class="text-secondary">Publication Year</small>
                            <p class="fw-semibold mb-0" id="detailPublication">-</p>
                        </div>

                        <div class="col-6">
                            <small class="text-secondary">Stock</small>
                            <p class="fw-semibold mb-0" id="detailStock">-</p>
                        </div>
                    </div>

                    <hr class="my-0">

                    <div>
                        <small class="text-secondary">Description</small>
                        <p class="mb-0" id="detailDescription">-</p>
                    </div>

                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>

        </div>
    </div>
</div>

@push('scripts')
<script>
    (() => {
        const modal = document.getElementById('bookDetailModal');
        const errorMessage = document.getElementById('detailBookError');

        let currentRequest = null;

        const fields = {
            detailTitle: 'title',
            detailAuthor: 'author',
            detailCategory: 'category_name',
            detailPublisher: 'publisher',
            detailIsbn: 'isbn',
            detailPublication: 'publication',
            detailStock: 'quantity',
            detailDescription: 'description'
        };

        modal.addEventListener('show.bs.modal', async function(event) {
            const button = event.relatedTarget;

            if (!button) {
                return;
            }

            currentRequest?.abort();

            const request = new AbortController();
            currentRequest = request;

            errorMessage.classList.add('d-none');

            // Reset previous book information
            Object.keys(fields).forEach(id => {
                document.getElementById(id).textContent = '-';
            });

            try {
                const response = await fetch(button.dataset.url, {
                    headers: {
                        'Accept': 'application/json'
                    },
                    signal: request.signal
                });

                if (!response.ok) {
                    throw new Error('Failed to load book information.');
                }

                const book = await response.json();

                if (request.signal.aborted) {
                    return;
                }

                Object.entries(fields).forEach(([id, key]) => {
                    const value = book[key];

                    document.getElementById(id).textContent =
                        value === null || value === undefined || value === ''
                            ? '-'
                            : value;
                });

            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                errorMessage.textContent =
                    'Unable to load book information. Please try again.';

                errorMessage.classList.remove('d-none');

                console.error(error);
            }
        });

        modal.addEventListener('hide.bs.modal', function() {
            currentRequest?.abort();
        });
    })();
</script>
@endpush
