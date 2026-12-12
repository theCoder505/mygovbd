@php
    $dashboard = true;
@endphp

@extends('layouts.app')
@section('css')
    <link rel="stylesheet" href="//cdn.datatables.net/1.12.1/css/jquery.dataTables.min.css">
    <style>
         .more{
        
              -webkit-user-select: none; /* Safari */
  -ms-user-select: none; /* IE 10 and IE 11 */
  user-select: none; /* Standard syntax */
        }
        .more-menue{
              display:none;
              -webkit-user-select: none; /* Safari */
              -ms-user-select: none; /* IE 10 and IE 11 */
              user-select: none; /* Standard syntax */
        }
          .more:hover> .more-menue{
            display:block;
        }
    </style>
@endsection
@section('main-content')
@if(auth()->user()->role==1)
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-dark  text-center">
                    <h2 class="mb-0 text-white">users</h2>
                </div>
                <div class="card-body mt-5">
                    <div class="table-responsive">
                        <table class="table" id="myTable">
                            <thead>
                            <tr>
                                <th>#SL</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Mobile</th>
                                <th>Document Added</th>
                                <th>Available Amount</th>
                                <th>Action</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach ($users as $user)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $user->name }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td>{{ $user->mobile }}</td>
                                    <td> <span class="badge bg-info"> {{ DB::table('information')->where('created_by',$user->id)->count() }} </span></td>

                                    <td> <span class="badge bg-info"> {{number_format($user->paymentTransaction->sum('amount')-$user->orderTransaction->sum('amount'),2) }} TK </span></td>
                                    <td>
                                        <div class="dropdown mr-1">
                                            <button type="button" class="btn btn-secondary dropdown-toggle"
                                                    id="dropdownMenuOffset" data-toggle="dropdown" aria-haspopup="true"
                                                    aria-expanded="false" data-offset="10,20">
                                                Action
                                            </button>
                                            <div class="dropdown-menu" aria-labelledby="dropdownMenuOffset">
                                                <a class="dropdown-item" href="{{route('information.index',Crypt::encrypt($user->id))}}"> <i class="fa fa-eye mr-2"></i> View Docs</a>

                                                <a onclick="
                                                    document.getElementById('user_id').value={!! $user->id !!}
                                                " data-bs-toggle="modal" data-bs-target="#exampleModal" class="dropdown-item" href="javascript::void(0)"> <i class="fa fa-eye mr-2"></i> Add Amount</a>
                                             
                                                <div class="dropdown-item more" href="#"><i class="fa fa-box mr-2"></i>More...
                                                 <div class="more-menue mt-3"><a class="d-block" href="{{route('user-delete',$user->id)}}"><i class="fa fa-trash mr-2"></i>Delete</a>
                                                 <br>
                                      
                                                 <a class="mt-3" href="{{route('change-password.user',$user->id)}}"><i class="fa fa-recycle mr-2"></i>Change Password</a>
                                                 </div>
                                                 </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Button trigger modal -->

  
  <!-- Modal -->
  <form action="{{ route('add-amount') }}" method="POST">
    @csrf
  <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h1 class="modal-title fs-5" id="exampleModalLabel">Add Amount</h1>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            <input hidden type="text" name="user_id" id="user_id">
          <label class="form-label text-light" for="amount">Amount</label>
          <input style="border:1px solid gray" type="number" id="amount" name="amount" class="form-control" placeholder="Enter your credits" required>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary">Save changes</button>
        </div>
      </div>
    </div>
  </div>
</form>
    @endif
@endsection
@section('javascript')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
    <script src="//cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-HwwvtgBNo3bZJJLYd8oVXjrBZt8cqVSpeBNS5n7C8IVInixGAoxmnlMuBnhbgrkm" crossorigin="anonymous"></script>
    <script>
        $(document).ready(function() {
            $('#myTable').DataTable();
        });
    </script>
@endsection
