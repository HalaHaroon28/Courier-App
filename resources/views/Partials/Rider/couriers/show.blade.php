@include('partials.rider.navbar')

<div class="container-fluid mt-4">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Courier Details #{{ $courier->id }}</h3>
                    <div class="card-tools">
                        <a href="{{ route('rider.couriers.index') }}" class="btn btn-default btn-sm">
                            <i class="fas fa-arrow-left"></i> Back to List
                        </a>
                    </div>
                </div>
                <!-- /.card-header -->
                
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header bg-primary text-white">
                                    <h5>Sender Information</h5>
                                </div>
                                <div class="card-body">
                                    <table class="table table-bordered">
                                        <tr>
                                            <th width="150">Name:</th>
                                            <td>{{ $courier->sendername }}</td>
                                        </tr>
                                        <tr>
                                            <th>Email:</th>
                                            <td>{{ $courier->senderemail }}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header bg-success text-white">
                                    <h5>Receiver Information</h5>
                                </div>
                                <div class="card-body">
                                    <table class="table table-bordered">
                                        <tr>
                                            <th width="150">Name:</th>
                                            <td>{{ $courier->receivername }}</td>
                                        </tr>
                                        <tr>
                                            <th>Email:</th>
                                            <td>{{ $courier->receiveremail }}</td>
                                        </tr>
                                        <tr>
                                            <th>Phone:</th>
                                            <td>{{ $courier->phoneno }}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-header bg-info text-white">
                                    <h5>Delivery Information</h5>
                                </div>
                                <div class="card-body">
                                    <table class="table table-bordered">
                                        <tr>
                                            <th width="150">Address:</th>
                                            <td>{{ $courier->address }}</td>
                                        </tr>
                                        <tr>
                                            <th>Status:</th>
                                            <td>
                                                @php
                                                    $statusColors = [
                                                        'pending' => 'warning',
                                                        'accepted' => 'info',
                                                        'in_transit' => 'primary',
                                                        'delivered' => 'success',
                                                        'cancelled' => 'danger'
                                                    ];
                                                @endphp
                                                <span class="badge badge-{{ $statusColors[$courier->status] ?? 'secondary' }} badge-lg" style="font-size: 14px; padding: 8px 12px;">
                                                    {{ ucfirst(str_replace('_', ' ', $courier->status)) }}
                                                </span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>Assigned Rider:</th>
                                            <td>{{ $courier->rider->name ?? 'Not Assigned' }}</td>
                                        </tr>
                                        <tr>
                                            <th>Created Date:</th>
                                            <td>{{ $courier->created_at->format('d-m-Y H:i') }}</td>
                                        </tr>
                                        <tr>
                                            <th>Last Updated:</th>
                                            <td>{{ $courier->updated_at->format('d-m-Y H:i') }}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-md-12">
                            <a href="{{ route('rider.couriers.edit', $courier->id) }}" class="btn btn-primary">
                                <i class="fas fa-edit"></i> Update Status
                            </a>
                            <a href="{{ route('rider.couriers.index') }}" class="btn btn-default">
                                <i class="fas fa-arrow-left"></i> Back to List
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@include('partials.rider.footer')