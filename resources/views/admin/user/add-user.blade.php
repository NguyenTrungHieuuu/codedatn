@extends('layout.admin.home')
@section('content_admin')
<div class="cr-page-title cr-page-title-2">
    <div class="cr-breadcrumb">
        <h5>Add user</h5>
    </div>
</div>
<form class="row" method="POST" action="{{route('user.store')}}" enctype="multipart/form-data">
    @csrf
    <div class="col-md-12">
        <div class="cr-card card-default">
            <div class="cr-card-content">
                <div class="row cr-product-uploads">
                    <div class="col-lg-4 mb-991">
                        <div class="cr-vendor-img-upload">
                            <div class="cr-vendor-main-img">
                                <div class="avatar-upload">
                                    <div class="avatar-edit">
                                        <input type='file' name="avatar" id="product_main"
                                               class="cr-image-upload"
                                               accept=".png, .jpg, .jpeg">
                                        <label><i class="ri-pencil-line"></i></label>
                                    </div>
                                    <div class="avatar-preview cr-preview">
                                        <div class="imagePreview cr-div-preview">
                                            <img class="cr-image-preview"
                                                 src="{{asset('assets/admin/img/product/preview.jpg')}}"
                                                 alt="edit">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-8">
                        <div class="cr-vendor-upload-detail">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">User Name</label>
                                    <input type="text" class="form-control @error('username') is-invalid @enderror" value="{{ old('username') }}" name="username" placeholder="">
                                    @error('username')
                                    <p class="text-danger">{{ $message }}</p>
                                    @enderror
                                </div>
                                
                                <div class="col-md-6">
                                    <label for="inputEmail4" class="form-label">Email</label>
                                    <input type="email" name="email" class="form-control slug-title"
                                           id="inputEmail4">
                                    @error('')
                                        <p class="text-danger">{{$message}}</p>
                                    @enderror

                                    
                                </div>

                                <div class="col-md-6">
                                    <label for="inputEmail4" class="form-label">Password</label>
                                    <input type="password" name="password" class="form-control slug-title"
                                           id="inputEmail4">
                                    @error('')
                                        <p class="text-danger">{{$message}}</p>
                                    @enderror
                                </div>
                                
                                
                                <div class="col-md-6">
                                    <label class="form-label">Select gender</label>
                                    <select name="gender" class="form-control form-select">
                                        <option value=""></option>
                                       <option value="1">Nam</option>
                                       <option value="0">Nữ</option>
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label for="inputEmail4" class="form-label">Phone</label>
                                    <input type="number" name="phone" class="form-control slug-title"
                                           id="inputEmail4">
                                    @error('')
                                        <p class="text-danger">{{$message}}</p>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="inputEmail4" class="form-label">Birthday</label>
                                    <input type="date" name="birthday" class="form-control slug-title"
                                           id="inputEmail4">
                                </div>

                                <div class="col-md-6">
                                    <label for="inputEmail4" class="form-label">Address</label>
                                    <input type="text" name="address" class="form-control slug-title"
                                           id="inputEmail4">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Select Role</label>
                                    <select name="role_id" class="form-control form-select">
                                        <option value=""></option>
                                       <option value="4">Admin</option>
                                       <option value="3">User</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Select Action</label>
                                    <select name="action" class="form-control form-select">
                                        <option value=""></option>
                                       <option value="1">Đang hoạt động</option>
                                       <option value="0">Tạm khóa</option>
                                    </select>
                                </div>
                               
                              
                                <div class="col-md-12">
                                    <button type="submit" class="btn cr-btn-primary">Submit</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
