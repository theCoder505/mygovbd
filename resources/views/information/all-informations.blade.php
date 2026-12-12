@php
    $info = true;
@endphp

@extends('layouts.app')
@section('css')
    <link rel="stylesheet" href="{{asset('assets/css/datatable.min.css')}}">
@endsection
@section('main-content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-dark  d-flex justify-content-between">
                    <div class="align-items-center">
                        <h2 class="mb-0 text-white">Informations of</h2>
                    </div>
                    <div >
                        <a href="{{route('information.create')}}" class="btn btn-info text-white">Add Information</a>
                    </div>
                </div>
                <div class="card-body mt-5">
                    <div class="table-responsive">
                        <table class="table" id="myTable">
                            <thead>
                                <tr>
                                    <th>#SL</th>
                                    <th>Name</th>
                                    <th>NID</th>
                                    <th>Passport</th>
                                    <th>Created at</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($informations as $information)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $information->name }}</td>
                                        <td>{{ $information->nid }}</td>
                                        <td>{{ $information->passport }}</td>
                                        <td>{{ $information->created_at->format('d M Y') }}</td>
                                        <td>
                                            <div class="dropdown mr-1">
                                                <button type="button" class="btn btn-secondary dropdown-toggle"
                                                    id="dropdownMenuOffset" data-toggle="dropdown" aria-haspopup="true"
                                                    aria-expanded="false" data-offset="10,20">
                                                    Action
                                                </button>
                                                <div class="dropdown-menu" aria-labelledby="dropdownMenuOffset">
                                                    <a class="dropdown-item" href="{{route('information.edit',Crypt::encrypt($information->id))}}"> <i class="fa fa-edit mr-2"></i> edit</a>
                                                    <a class="dropdown-item" href="{{route('verify_online',$information->url)}}"><i class="fa fa-eye mr-2"></i>Verify Page</a>
                                                    <a  class="dropdown-item" href="{{route('download_pdf',$information->id)}}"><i class="fa fa-download mr-2"></i>Download</a> 
                                                    @if(auth()->user()->role==1)
                                                    <a class="dropdown-item" href="{{route('info-delete',$information->id)}}"><i class="fa fa-trash mr-2"></i>Delete</a> 
                                                    @endif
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
        
        // document.getElementById('dwn').addEventListener('click',function(){
        //     setTimeout(function(){
        //         window.location.reload()
        //     },8000)
            
        //  })
    </script>
@endsection
