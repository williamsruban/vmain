<?php
use App\Models\ApiTypeCategory;
$apiTypes = ApiTypeCategory::all();

?>
<x-admin-header title="API AUTH" />
@include('admin.include.navbar')
@include('admin.include.sidebar')
<div class="main-content">
    <div class="container">
        <div class="card shadow rounded p-2">
            <form action="{{url('admin/add-api-auth')}}" method="post">
                @csrf
                <div class="row">
                    <div class="col-lg-6">
                        <label for="">ADD API CREDENTIALS </label>
                        <input type="text" name="name" placeholder="Person Name" class="form-control" required>
                    </div>
                    
                    <div class="col-lg-6">
                        <label for="">API Type</label>
                        <select name="apitype[]" id="select-multiple" class="form-control" multiple required>
                            @foreach ($apiTypes as $item)
                            <option value="{{$item->name}}">{{$item->name}}</option>
                            @endforeach
                            
                            
                            
                        </select>
                    </div>
                    <div class="col-lg-6">
                        <label for="">Email </label>
                        <input type="text" name="email" placeholder="Email" class="form-control" required>
                        @error('email')
                        <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                    </div>
                  
                    <div class="col-lg-2 my-4">
                        <button type="submit" class="btn btn-primary">GENERATE</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <div class="container-fluid">
        <table class="table table-hover table-responsive">
            <thead class="thead-dark">
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">NAME</th>
                    <th scope="col">EMAIL</th>
                    <th scope="col">APIKEY</th>
                    <th scope="col">API TYPE</th>
                    <th scope="col">STATUS</th>
                    <th scope="col">ATTACH</th>
                    <th scope="col">ACTION</th>
                </tr>
            </thead>
            <tbody>
                @if(count($data))
                <?php $sl = 1?>
                @foreach ($data as $item)


                <tr>
                    <th scope="row">{{$sl++}}</th>
                    <td>{{$item->name}}</td>
                    <td>{{$item->email}}</td>
                    <td>{{$item->api_key}}</td>
                    <td>{{$item->api_type}}</td>
                    <td><span class="badge badge-primary">{{$item->status}} </span></td>

                    <td >
                        {{-- <form action="{{url('update-api-access')}}" method="post">
                        <select name="apitype" class="form-control" >
                            <option value="MENU">MENU</option> 
                            
                        </select>
                        <input type="hidden" name="apiId" value="{{$item->id}}">
                        <button class="btn btn-secondary">ADD</button>
                        </form> --}}
                    </td>


                    <td>
                        @if ($item->status == 'ACTIVE')
                        <a href="{{url('admin/disable-api-auth/'.$item->id)}}"><button class="btn btn-danger"><i class="fa fa-ban"></i></button></a>    
                        @else
                        <a href="{{url('admin/enable-api-auth/'.$item->id)}}"><button class="btn btn-success"><i class="fa fa-check"></i></button></a>    

                        @endif
                    </td>
                </tr>

                @endforeach

                @else
                @include('extras.empty')
                @endif


            </tbody>
        </table>
        <div class="pagination">
            {{$data->links('vendor.pagination.bootstrap-4')}}
        </div>

    </div>
</div>
@include('admin.include.footer')