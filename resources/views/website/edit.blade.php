<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Update Project</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <style>

    </style>
</head>

<body style="background-image: url('https://cdn.pixabay.com/photo/2018/02/04/13/04/color-3129832_1280.jpg')">
    {{-- ,$project->id --}}
    <form method="POST" action="{{ url('website/update',$project->id) }}" enctype="multipart/form-data">
    @csrf
    
    {{-- for pass id in form field --}}
    {{-- <input type="hidden" name="id" value="{{ $project->id }}" class="form-control" hidden /> --}}
   
    <section class="vh-100 bg-image" >
    <div class="mask d-flex align-items-center h-100  ">
    <div class="container h-100">
        <div class="row d-flex justify-content-center align-items-center h-100">
        <div class="col-12 col-md-9 col-lg-7 col-xl-6">
            <div class="card" style="border-radius: 15px;">
            <div class="card-body p-2">
                <h2 class="text-uppercase text-center m-2">Update Project </h2>

                
                <div data-mdb-input-init class="form-outline m-3">
                    <input type="text" name="project_title" value="{{ $project->project_title }}" class="form-control" placeholder="Enter Project Title" required/>
                    @error('project_title')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div data-mdb-input-init class="form-outline m-3 ">
                    
                    <select name="department" class="form-control">
                        <option value="">{{$project->department}}</option>
                        <option value="Project Owner">Project Owner</option>
                        <option value="Project Manager">Project Manager</option>
                        <option value="Frontend Developer">Frontend Developer</option>
                        <option value="Backend Developer">Backend Developer</option>
                        <option value="UI/UX Designer">UI/UX Designer</option>
                        <option value="Tester">Tester</option>
                        <option value="Scrum Master">Scrum Master</option>
                        <option value="Quality Assurance Engineer">Quality Assurance Engineer</option>
                        <option value="Bussiness Analyst">Bussiness Analyst</option>
                    </select>
                </div>


                <div data-mdb-input-init class="form-outline m-3">
                    <input type="text"  name="used_languages" value="{{ $project->used_languages }}" class="form-control " placeholder="Enter Used Languages" required />
                    @error('used_languages')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div data-mdb-input-init class="form-outline m-3">
                    <label class="form-label" for="status">Enter Project Desciption &emsp; : &emsp; </label>
                    <textarea  name="description"  class="form-control" rows="5" cols="30" required> {{$project->description }}</textarea> 
                </div>

                <div data-mdb-input-init class="form-outline m-3 ">
                    <label class="form-label" for="status">Status &emsp; : &emsp; </label>
                    <input type="radio"  name="status" value="Fully_Completed" {{ $project->status=="Fully_Completed"? 'checked':'' }}/> Fully_Completed
                    <input type="radio"  name="status" value="Partially_Completed" {{ $project->status=="Partially_Completed"? 'checked':'' }}/> Partially_Completed
                    <input type="radio"  name="status" value="Not_Completed" {{ $project->status=="Not_Completed"? 'checked':'' }}/> Not_Completed
                </div>

                <div class="d-flex justify-content-center m-5 ">
                    <button  type="submit" data-mdb-button-init
                    data-mdb-ripple-init class="btn btn-dark btn-block btn-lg gradient-custom-4 text-white">Update Project</button>
                </div>

                {{-- <p class="text-center text-muted mt-2 mb-0">Have already an account? <a href="{{ url('/') }}"
                    class="fw-bold text-body"><u>Login here</u></a></p>
--}}
            
            </div>
            </div>
        </div>
        </div>
    </div>
    </div>
    </section>

    </form> 
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
</body>
</html>

