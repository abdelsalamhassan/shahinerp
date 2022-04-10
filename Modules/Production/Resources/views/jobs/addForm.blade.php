<form action="{{url('/production')}}/jobs" method="post">
    @csrf
    <div class="form-group col-md-4">
        <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_type_id')}}</label>
        <select name="contract_id" id="contract_id" class="select2" required>
            @forelse($contracts as $contract)
                <option value="{{$contract->ContractID}}" @if($contract->ContractID == old('contract_id')) selected @endif>{{ $contract->Name }} - {{$contract->customer->name}}</option>
            @empty
            @endforelse
        </select>
    </div>
    <div class="form-group mb-0">
        <button type="submit" class="btn btn-primary btn-icon-anim">Add</button>
    </div>
</form>
