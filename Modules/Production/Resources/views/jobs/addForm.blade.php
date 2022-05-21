
    <form action="{{route('jobs.store')}}" method="post">
        @csrf
        <div class="form-group col-md-4">

            <label class="control-label mb-10 text-left">{{__('Select Project')}}</label>

            <select name="project_id" id="project_id" class="select2" required>

                @forelse($contracts as $contract)

                    <option value="{{$contract->ContractID}}"

                            @if($contract->ContractID == old('contract_id'))

                                selected
                            @endif>

                        {{ $contract->Name }}

                        @if($contract->customer)

                            - {{$contract->customer->Name}}
                        @endif
                    </option>
                @empty
                @endforelse
            </select>
        </div>

        <div class="form-group">

            <button type="submit" class="btn btn-primary btn-icon-anim mt-30">Add</button>
        </div>
    </form>

