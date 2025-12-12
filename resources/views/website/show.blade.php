<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <style>
        .card{
            padding: 40px;
            margin: 25px;
            color: rgb(65, 62, 39)
            
        }
        .btn-text-right{
        text-align: right;	
        }
    
        
    </style>
</head>
<body style="background-image: url('https://cdn.pixabay.com/photo/2018/07/10/01/32/purple-3527691_1280.jpg');">
    @include('messages')
    <div class="container mb-3">
        
        <h3 style="margin-top: 15px" class="text-white">Information About {{ $project->project_title }}.</h3>

        
        <div class="card" style="background-color:#FFA07A">

            <h4 class="text-center p-4" style="color: rgb(0, 0, 0)"> Project Details</h4>
            
            <div style="margin-left:350px">

                <h5>Project Title &emsp; &emsp;&emsp;: &emsp; {{ $project->project_title }} </h5>

                <h5>Department &emsp; &emsp; &emsp;: &emsp; {{ $project->department}}</h5>

                <h5>Languages Used &emsp; : &emsp; {{ $project->used_languages }}</h5>

                <h5>Description &emsp; &emsp; &emsp;: &emsp; {{ $project->description }}</h5>

                <h5>Status &emsp; &emsp;&emsp;&emsp;&emsp;: &emsp; {{ $project->status }}</h5>

                <h5>Created Date &emsp; &emsp;: &emsp; {{ $project->created_at }}</h5>

                <h5>Updated Date &emsp; &emsp;: &emsp; {{ $project->updated_at }}</h5>

            </div>

            <div class="btn-text-right  p-2 ">
                <a type="button" href="{{ url('website/delete/'.$project->id) }}" class="btn btn-danger p-2">Delete Project</a>
            </div>
            

           
        </div/>
        <div class="m-2 mb-4">
            

            <a href="{{ url('website/list') }}" class="btn btn-success mx-4">See Projects</a>

            <a href="{{ url('logout') }}" class="btn btn-danger mx-4">Logout</a>

        </div>
         
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>

</body>
</html>