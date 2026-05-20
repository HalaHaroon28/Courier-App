@include('partials.admin.navbar')
<br> <br>
<div class="container-fluid mt-5">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Edit Courier #{{ $courier->id }}</h3>
                    <div class="card-tools">
                        <a href="{{ route('admin.couriers.index') }}" class="btn btn-default btn-sm">
                            <i class="fas fa-arrow-left"></i> Back to List
                        </a>
                    </div>
                </div>
                
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible">
                            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                            {{ session('success') }}
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible">
                            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                            {{ session('error') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible">
                            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('admin.couriers.update', $courier->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6">
                                <h5>Sender Information</h5>
                                <div class="form-group">
                                    <label for="sendername">Sender Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('sendername') is-invalid @enderror" id="sendername" name="sendername" value="{{ old('sendername', $courier->sendername) }}" required>
                                    @error('sendername')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="senderemail">Sender Email <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control @error('senderemail') is-invalid @enderror" id="senderemail" name="senderemail" value="{{ old('senderemail', $courier->senderemail) }}" required>
                                    @error('senderemail')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <h5>Receiver Information</h5>
                                <div class="form-group">
                                    <label for="receivername">Receiver Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('receivername') is-invalid @enderror" id="receivername" name="receivername" value="{{ old('receivername', $courier->receivername) }}" required>
                                    @error('receivername')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="receiveremail">Receiver Email <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control @error('receiveremail') is-invalid @enderror" id="receiveremail" name="receiveremail" value="{{ old('receiveremail', $courier->receiveremail) }}" required>
                                    @error('receiveremail')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="phoneno">Phone Number <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('phoneno') is-invalid @enderror" id="phoneno" name="phoneno" value="{{ old('phoneno', $courier->phoneno) }}" required>
                                    @error('phoneno')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="status">Status <span class="text-danger">*</span></label>
                                    <select class="form-control @error('status') is-invalid @enderror" id="status" name="status" required>
                                        <option value="">Select Status</option>
                                        <option value="pending" {{ old('status', $courier->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="accepted" {{ old('status', $courier->status) == 'accepted' ? 'selected' : '' }}>Accepted</option>
                                        <option value="in_transit" {{ old('status', $courier->status) == 'in_transit' ? 'selected' : '' }}>In Transit</option>
                                        <option value="delivered" {{ old('status', $courier->status) == 'delivered' ? 'selected' : '' }}>Delivered</option>
                                        <option value="cancelled" {{ old('status', $courier->status) == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                    </select>
                                    @error('status')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="rider_id">Assign Rider</label>
                                    <select class="form-control @error('rider_id') is-invalid @enderror" id="rider_id" name="rider_id">
                                        <option value="">Select Rider (Optional)</option>
                                        @foreach($riders as $rider)
                                            <option value="{{ $rider->id }}" {{ old('rider_id', $courier->rider_id) == $rider->id ? 'selected' : '' }}>
                                                {{ $rider->name }} ({{ $rider->email }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('rider_id')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="address">Delivery Address <span class="text-danger">*</span></label>
                                    <textarea class="form-control @error('address') is-invalid @enderror" id="address" name="address" rows="3" required>{{ old('address', $courier->address) }}</textarea>
                                    @error('address')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Update Courier
                            </button>
                            <a href="{{ route('admin.couriers.index') }}" class="btn btn-default">
                                <i class="fas fa-times"></i> Cancel
                            </a>
                        </div>
                    </form>
                </div>
                <!-- /.card-body -->
                
                <div class="card-footer">
                    <small class="text-muted">Created: {{ $courier->created_at->format('d-m-Y H:i') }}</small><br>
                    <small class="text-muted">Last Updated: {{ $courier->updated_at->format('d-m-Y H:i') }}</small>
                </div>
            </div>
        </div>
    </div>
</div>

@include('partials.admin.footer')