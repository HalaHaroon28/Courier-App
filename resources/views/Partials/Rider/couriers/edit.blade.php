@include('partials.rider.navbar')

<div class="container-fluid mt-4">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Update Courier Status #{{ $courier->id }}</h3>
                    <div class="card-tools">
                        <a href="{{ route('rider.couriers.index') }}" class="btn btn-default btn-sm">
                            <i class="fas fa-arrow-left"></i> Back to List
                        </a>
                    </div>
                </div>
                
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="card bg-light">
                                <div class="card-header">
                                    <h5>Sender Information</h5>
                                </div>
                                <div class="card-body">
                                    <p><strong>Name:</strong> {{ $courier->sendername }}</p>
                                    <p><strong>Email:</strong> {{ $courier->senderemail }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card bg-light">
                                <div class="card-header">
                                    <h5>Receiver Information</h5>
                                </div>
                                <div class="card-body">
                                    <p><strong>Name:</strong> {{ $courier->receivername }}</p>
                                    <p><strong>Email:</strong> {{ $courier->receiveremail }}</p>
                                    <p><strong>Phone:</strong> {{ $courier->phoneno }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="card bg-light">
                                <div class="card-header">
                                    <h5>Delivery Address</h5>
                                </div>
                                <div class="card-body">
                                    <p>{{ $courier->address }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <form action="{{ route('rider.couriers.update', $courier->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="status">Update Status <span class="text-danger">*</span></label>
                                    <select class="form-control @error('status') is-invalid @enderror" id="status" name="status" required>
                                        <option value="">Select Status</option>
                                        <option value="pending" {{ $courier->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="accepted" {{ $courier->status == 'accepted' ? 'selected' : '' }}>Accepted</option>
                                        <option value="in_transit" {{ $courier->status == 'in_transit' ? 'selected' : '' }}>In Transit</option>
                                        <option value="delivered" {{ $courier->status == 'delivered' ? 'selected' : '' }}>Delivered</option>
                                        <option value="cancelled" {{ $courier->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                    </select>
                                    @error('status')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Update Status
                            </button>
                            <a href="{{ route('rider.couriers.index') }}" class="btn btn-default">
                                <i class="fas fa-times"></i> Cancel
                            </a>
                        </div>
                    </form>
                </div>
                
                <div class="card-footer">
                    <small class="text-muted">Assigned on: {{ $courier->created_at->format('d-m-Y H:i') }}</small><br>
                    <small class="text-muted">Current Status: 
                        @php
                            $statusColors = [
                                'pending' => 'warning',
                                'accepted' => 'info',
                                'in_transit' => 'primary',
                                'delivered' => 'success',
                                'cancelled' => 'danger'
                            ];
                        @endphp
                        <span class="badge badge-{{ $statusColors[$courier->status] ?? 'secondary' }}">
                            {{ ucfirst(str_replace('_', ' ', $courier->status)) }}
                        </span>
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>

@include('partials.rider.footer')