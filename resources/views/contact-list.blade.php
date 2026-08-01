<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Contact List</title>
  <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.css') }}">
  <style>
    body {
      background-color: #f8f9fa;
    }
    .container {
      background-color: white;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 0 15px rgba(0,0,0,0.1);
      margin-top: 50px;
    }
    h2 {
      margin-bottom: 25px;
      color: #343a40;
      font-weight: bold;
    }
    .table th {
      background-color: #007bff;
      color: white;
    }
    .table td, .table th {
      vertical-align: middle;
    }
  </style>
</head>
<body>

  <div class="container">
    <h2 class="text-center">📬 Contact Messages</h2>
    @if(count($contacts) > 0)
      <table class="table table-hover table-striped table-bordered">
        <thead class="text-center">
          <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Number</th>
            <th>Message</th>
            <th>Sent At</th>
          </tr>
        </thead>
        <tbody>
          @foreach($contacts as $contact)
            <tr>
              <td>{{ $contact->name }}</td>
              <td>{{ $contact->email }}</td>
              <td>{{ $contact->number }}</td>
              <td>{{ $contact->message }}</td>
              <td>{{ $contact->created_at->format('d M Y - H:i A') }}</td>
            </tr>
          @endforeach
        </tbody>
      </table>
    @else
      <div class="alert alert-info text-center">
        No contact messages found.
      </div>
    @endif
  </div>

</body>
</html>
