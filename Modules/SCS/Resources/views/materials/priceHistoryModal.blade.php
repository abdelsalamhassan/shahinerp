<!-- Price History Modal -->
{{--@can('view-price-history')--}}
<div class="modal fade" id="priceHistoryModal" role="dialog" aria-labelledby="priceHistoryLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="priceHistoryLabel" >Price Change History</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <table class="table table-bordered">
                    <thead>
                    <tr>
                        <th>Old Price</th>
                        <th>New Price</th>
                        <th>Updated By</th>
                        <th>Changed At</th>
                        <th>Method</th>
                    </tr>
                    </thead>
                    <tbody id="priceHistoryBody"></tbody>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
{{--@endcan--}}
