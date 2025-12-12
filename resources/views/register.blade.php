<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>new register page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <style>
    
    </style>
</head>

<body>
    

    <section class="vh-100 bg-image" style="background-image: url('https://cdn.pixabay.com/photo/2018/02/28/19/30/sunset-3188882_1280.jpg');">
    <div class="mask d-flex align-items-center h-100 gradient-custom-3">
    <div class="container h-100">
        <div class="row d-flex justify-content-center align-items-center h-100">
        <div class="col-12 col-md-9 col-lg-7 col-xl-6">
            <div class="card" style="border-radius: 24px;">
            <div class="card-body p-2">
                <h3 class="text-uppercase text-center m-2">Create an account</h3>

                <form method="POST" action="{{ url('register') }}" enctype="multipart/form-data">
                    @csrf
                <div data-mdb-input-init class="form-outline m-3">
                    <input type="text" name="first_name" value="{{ old('first_name') }}" class="form-control" placeholder="Enter First name"/>
                    @error('first_name')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div data-mdb-input-init class="form-outline m-3">
                    <input type="text"  name="last_name" value="{{ old('last_name') }}" class="form-control " placeholder="Enter Last name"/>
                    @error('last_name')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div data-mdb-input-init class="form-outline m-3">
                    <input type="email"  name="email" value="{{ old('email') }}" class="form-control" placeholder="Enter Email" />
                    @error('email')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div data-mdb-input-init class="form-outline m-3">
                    <input type="password" name="password" value="{{ old('password') }}" class="form-control" placeholder="Enter Password" />
                    @error('password')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div data-mdb-input-init class="form-outline m-3">
                    <input type="number" name="phone" value="{{ old('phone') }}" class="form-control" placeholder="Enter Mobile" />
                    @error('phone')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div data-mdb-input-init class="form-outline m-3">
                    <input type="file" name="image" class="form-control" />
                    
                </div>
                <div data-mdb-input-init class="form-outline m-3 ">
                    <label class="form-label" for="form2Example3g">Gender &emsp;: &emsp;&emsp;   </label>
                    <input type="radio"  name="gender" value="male" checked/> Male
                    <input type="radio"  name="gender" value="female"/> Female
                </div>

                <div data-mdb-input-init class="form-outline m-3 ">
                    <label class="form-label" for="form2Example3g">Hobby &emsp;: &emsp;&emsp; </label>
                    <input type="checkbox"  name="hobby[]" value="reading"/> Reading
                    <input type="checkbox"  name="hobby[]" value="playing"/> Playing
                    <input type="checkbox"  name="hobby[]" value="singing"/> Singing
                </div>

                <div data-mdb-input-init class="form-outline m-3 ">
                    
                    <select name="city_id" id="" class="form-control" >
                        <option value="">Select City</option>
                        <option value="1">Surat</option>
                        <option value="2">Mumbai</option>
                        <option value="3">Pune</option>
                        <option value="4">Hydrabad</option>
                    </select>
                </div>

                <div class="form-check d-flex justify-content-center m-3">
                    <input class="form-check-input me-2" type="checkbox" value="" id="form2Example3cg" />
                    <label class="form-check-label" for="form2Example3g">
                    I agree all statements in <a href="#!" class="text-body"><u>Terms of service</u></a>
                    </label>
                </div>

                <div class="d-flex justify-content-center">
                    <button  type="submit" data-mdb-button-init
                    data-mdb-ripple-init class="btn btn-success btn-block btn-lg gradient-custom-4 text-body">Register</button>
                </div>

                <p class="text-center text-muted mt-2 mb-0">Have already an account? <a href="{{ url('/') }}"
                    class="fw-bold text-body"><u>Login here</u></a></p>

                </form>

            </div>
            </div>
        </div>
        </div>
    </div>
    </div>
    </section>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
</body>
</html>
