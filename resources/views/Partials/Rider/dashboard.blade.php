@include('partials.rider.navbar')

<div class="container-fluid mt-4">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Rider Dashboard</h3>
                </div>
                <div class="card-body">
                    @php
                        $riderId = Auth::id();
                        $totalAssigned = \App\Models\Courier::where('rider_id', $riderId)->count();
                        $delivered = \App\Models\Courier::where('rider_id', $riderId)->where('status', 'delivered')->count();
                        $inTransit = \App\Models\Courier::where('rider_id', $riderId)->where('status', 'in_transit')->count();
                        $pending = \App\Models\Courier::where('rider_id', $riderId)->where('status', 'pending')->count();
                        $accepted = \App\Models\Courier::where('rider_id', $riderId)->where('status', 'accepted')->count();
                    @endphp
                    
                    <div class="row">
                        <div class="col-lg-3 col-6">
                            <div class="small-box bg-info">
                                <div class="inner">
                                    <h3>{{ $totalAssigned }}</h3>
                                    <p>Total Assigned</p>
                                </div>
                                <div class="icon">
                                    <i class="fas fa-shipping-fast"></i>
                                </div>
                                <a href="{{ route('rider.couriers.index') }}" class="small-box-footer">
                                    View All <i class="fas fa-arrow-circle-right"></i>
                                </a>
                            </div>
                        </div>
                        
                        <div class="col-lg-3 col-6">
                            <div class="small-box bg-success">
                                <div class="inner">
                                    <h3>{{ $delivered }}</h3>
                                    <p>Delivered</p>
                                </div>
                                <div class="icon">
                                    <i class="fas fa-check-circle"></i>
                                </div>
                                <a href="{{ route('rider.couriers.index', ['status' => 'delivered']) }}" class="small-box-footer">
                                    View <i class="fas fa-arrow-circle-right"></i>
                                </a>
                            </div>
                        </div>
                        
                        <div class="col-lg-3 col-6">
                            <div class="small-box bg-primary">
                                <div class="inner">
                                    <h3>{{ $inTransit }}</h3>
                                    <p>In Transit</p>
                                </div>
                                <div class="icon">
                                    <i class="fas fa-truck"></i>
                                </div>
                                <a href="{{ route('rider.couriers.index', ['status' => 'in_transit']) }}" class="small-box-footer">
                                    View <i class="fas fa-arrow-circle-right"></i>
                                </a>
                            </div>
                        </div>
                        
                        <div class="col-lg-3 col-6">
                            <div class="small-box bg-warning">
                                <div class="inner">
                                    <h3>{{ $pending + $accepted }}</h3>
                                    <p>Pending/Accepted</p>
                                </div>
                                <div class="icon">
                                    <i class="fas fa-clock"></i>
                                </div>
                                <a href="{{ route('rider.couriers.index') }}" class="small-box-footer">
                                    View <i class="fas fa-arrow-circle-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Recent Couriers -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5>Recent Assignments</h5>
                                </div>
                                <div class="card-body">
                                    @php
                                        $recentCouriers = \App\Models\Courier::where('rider_id', $riderId)
                                                                            ->orderBy('created_at', 'desc')
                                                                            ->limit(5)
                                                                            ->get();
                                    @endphp
                                    
                                    @if($recentCouriers->count() > 0)
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th>ID</th>
                                                    <th>Receiver</th>
                                                    <th>Status</th>
                                                    <th>Date</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($recentCouriers as $courier)
                                                <tr>
                                                    <td>{{ $courier->id }}</td>
                                                    <td>{{ $courier->receivername }}</td>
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
                                                        <span class="badge badge-{{ $statusColors[$courier->status] ?? 'secondary' }}">
                                                            {{ ucfirst(str_replace('_', ' ', $courier->status)) }}
                                                        </span>
                                                    </td>
                                                    <td>{{ $courier->created_at->format('d-m-Y') }}</td>
                                                    <td>
                                                        <a href="{{ route('rider.couriers.show', $courier->id) }}" class="btn btn-info btn-sm">
                                                            View
                                                        </a>
                                                    </td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    @else
                                        <p class="text-center">No couriers assigned yet.</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@include('partials.rider.footer')