<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6f9;
        }
        .card {
            border: none;
            border-radius: 10px;
        }
        .navbar {
            background: #343a40;
        }
        .navbar-brand {
            color: #fff;
            font-weight: bold;
        }
        .table th {
            background: #343a40;
            color: #fff;
        }
        .btn-delete {
            background: #dc3545;
            color: white;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar p-3">
    <div class="container-fluid">
        <span class="navbar-brand">Admin Panel</span>
    </div>
    <a href="/logout" class="btn btn-danger btn-sm">Logout</a>
</nav>

<div class="container mt-4">

    <div class="card shadow p-4">
        <h4 class="mb-3">📩 Contact Messages</h4>
<div class="row mb-4">

    <div class="col-md-4">
        <div class="card p-3 text-center shadow">
            <h5>Total Messages</h5>
            <h2>{{ $contacts->count() }}</h2>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card p-3 text-center shadow">
            <h5>Today Messages</h5>
            <h2>{{ \App\Models\Contact::whereDate('created_at', today())->count() }}</h2>
        </div>
    </div>

</div>
<form method="GET" action="/admin" class="mb-3">
    <input type="text" name="search" placeholder="Search by name/email" class="form-control">
</form>
        <table class="table table-bordered text-center align-middle">
            @if($contacts->count() == 0)
<tr>
    <td colspan="5">No Data Found</td>
</tr>
@endif
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Message</th>
                <th>Action</th>
            </tr>

            @foreach($contacts as $contact)
            <tr id="row-{{ $contact->id }}">
                <td>{{ $contact->id }}</td>
                <td>{{ $contact->name }}</td>
                <td>{{ $contact->email }}</td>
                <td>{{ $contact->message }}</td>
                <td>
                    <button class="btn btn-delete btn-sm" onclick="deleteData({{ $contact->id }})">
                        Delete
                    </button>
                </td>
            </tr>
            @endforeach

        </table>
        {{ $contacts->links() }}

    </div>
</div>


<script>
function deleteData(id) {

    if(!confirm("Are you sure you want to delete?")) return;

    fetch('/delete/' + id, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(res => res.json())
    .then(data => {
        if(data.success){
            document.getElementById('row-' + id).remove();
        }
    });
}
</script>

</body>
</html>