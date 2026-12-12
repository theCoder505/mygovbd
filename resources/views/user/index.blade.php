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
                                        <td>
                                            <div class="dropdown mr-1">
                                                <button type="button" class="btn btn-secondary dropdown-toggle"
                                                    id="dropdownMenuOffset" data-toggle="dropdown" aria-haspopup="true"
                                                    aria-expanded="false" data-offset="10,20">
                                                    Action
                                                </button>
                                                <div class="dropdown-menu" aria-labelledby="dropdownMenuOffset">
                                                    <a class="dropdown-item" href="{{route('information.index',Crypt::encrypt($user->id))}}"> <i class="fa fa-eye mr-2"></i> View Docs</a>
                                                     <!--<a class="dropdown-item" href="{{route('user-delete',$user->id)}}"><i class="fa fa-trash mr-2"></i>Delete</a>-->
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
@endsection
@section('javascript')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
    <script src="//cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#myTable').DataTable();
        });
    </script>
@endsection
