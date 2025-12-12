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
            
            
        }
    </style>
</head>
<body style="background-image: url('https://cdn.pixabay.com/photo/2018/04/30/13/47/wallpaper-3362712_1280.jpg');">
    @include('messages')
    <div class="container mb-3 ">
        
        <h3 style="margin-top: 15px; color:rgb(32, 23, 23)" class="">Welcome {{ $user->first_name. " ".$user->last_name}}, To Home Page.</h3>

          <div class="card " style="background-image: url('https://cdn.pixabay.com/photo/2018/08/31/18/21/fantasy-3645269_1280.jpg'); background-size: cover; background-repeat: no-repeat; background-position: center; height: 400px">

            <h3 class="text-center p-2" style="color: rgb(0, 0, 0)"> Project Details</h3>
            
            <div style="margin-left:430px">


                <h5>User Image &emsp; : &emsp;<img src="{{ asset($user->image) }}" alt="User Image" style="width:110px; height:80px"></h5>

                <h5>UserName &emsp; : &emsp; {{ $user->first_name. " ".$user->last_name}}</h5>

                <h5>Hobby &emsp;&emsp; : &emsp; {{ $user->hobby }}</h5>

                <h5>Email &emsp; &emsp; &emsp;: &emsp; {{ $user->email }}</h5>

                <h5>Mobile No &emsp; : &emsp; {{ $user->phone }}</h5>

            </div>
            

           
        </div/>
        <div class="m-2 mb-4">
            <a href="{{ url('website/create') }}" class="btn btn-primary mx-4">Add Projects</a>

            <a href="{{ url('website/list') }}" class="btn btn-success mx-4">See Projects</a>

            <a href="{{ url('logout') }}" class="btn btn-danger mx-4">Logout</a>

        </div>
         
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>

</body>
</html>