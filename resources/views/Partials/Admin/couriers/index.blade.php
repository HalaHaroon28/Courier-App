@include('partials.admin.navbar')
<br> <br>
<div class="container-fluid mt-5">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Couriers Management</h3>
                    <div class="card-tools">
                        <a href="{{ route('admin.couriers.create') }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus"></i> Add New Courier
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <form action="{{ route('admin.couriers.index') }}" method="GET" class="form-inline">
                                <div class="input-group">
                                    <input type="text" name="search" class="form-control" placeholder="Search by name, email, phone..." value="{{ request('search') }}">
                                    <div class="input-group-append">
                                        <button class="btn btn-outline-secondary" type="submit">
                                            <i class="fas fa-search"></i> Search
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="col-md-6">
                            <form action="{{ route('admin.couriers.index') }}" method="GET" class="form-inline float-right">
                                <div class="input-group">
                                    <select name="status" class="form-control">
                                        <option value="">All Status</option>
                                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="accepted" {{ request('status') == 'accepted' ? 'selected' : '' }}>Accepted</option>
                                        <option value="in_transit" {{ request('status') == 'in_transit' ? 'selected' : '' }}>In Transit</option>
                                        <option value="delivered" {{ request('status') == 'delivered' ? 'selected' : '' }}>Delivered</option>
                                        <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                    </select>
                                    <div class="input-group-append">
                                        <button class="btn btn-outline-secondary" type="submit">
                                            <i class="fas fa-filter"></i> Filter
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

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
                    <form action="{{ route('admin.couriers.bulk-delete') }}" method="POST" id="bulkDeleteForm">
                        @csrf
                        <button type="button" class="btn btn-danger btn-sm mb-3" onclick="confirmBulkDelete()">
                            <i class="fas fa-trash"></i> Delete Selected
                        </button>

                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th width="50"><input type="checkbox" id="selectAll"></th>
                                    <th>ID</th>
                                    <th>Sender</th>
                                    <th>Receiver</th>
                                    <th>Phone</th>
                                    <th>Status</th>
                                    <th>Rider</th>
                                    <th>Created At</th>
                                    <th width="150">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($couriers as $courier)
                                <tr>
                                    <td><input type="checkbox" name="ids[]" value="{{ $courier->id }}" class="selectBox"></td>
                                    <td>{{ $courier->id }}</td>
                                    <td>
                                        <strong>{{ $courier->sendername }}</strong><br>
                                        <small>{{ $courier->senderemail }}</small>
                                    </td>
                                    <td>
                                        <strong>{{ $courier->receivername }}</strong><br>
                                        <small>{{ $courier->receiveremail }}</small>
                                    </td>
                                    <td>{{ $courier->phoneno }}</td>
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
                                    <td>{{ $courier->rider->name ?? 'Not Assigned' }}</td>
                                    <td>{{ $courier->created_at->format('d-m-Y') }}</td>
                                    <td>
                                        <a href="{{ route('admin.couriers.edit', $courier->id) }}" class="btn btn-info btn-sm">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <button type="button" class="btn btn-danger btn-sm" onclick="deleteCourier({{ $courier->id }})">
                                            <i class="fas fa-trash"></i> Delete
                                        </button>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="9" class="text-center">No couriers found.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </form>

                    <div class="mt-3">
                        {{ $couriers->appends(request()->query())->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<form id="deleteForm" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>

<script>
document.getElementById('selectAll').addEventListener('click', function() {
    var checkboxes = document.getElementsByClassName('selectBox');
    for(var i = 0; i < checkboxes.length; i++) {
        checkboxes[i].checked = this.checked;
    }
});

function deleteCourier(id) {
    if(confirm('Are you sure you want to delete this courier?')) {
        var form = document.getElementById('deleteForm');
        form.action = '{{ url("admin/couriers") }}/' + id;
        form.submit();
    }
}

function confirmBulkDelete() {
    var checkboxes = document.getElementsByClassName('selectBox');
    var selectedCount = 0;
    for(var i = 0; i < checkboxes.length; i++) {
        if(checkboxes[i].checked) {
            selectedCount++;
        }
    }
    
    if(selectedCount > 0) {
        if(confirm('Are you sure you want to delete ' + selectedCount + ' selected couriers?')) {
            document.getElementById('bulkDeleteForm').submit();
        }
    } else {
        alert('Please select at least one courier to delete.');
    }
}
</script>

@include('partials.admin.footer')