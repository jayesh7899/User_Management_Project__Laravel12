<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Project List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <style>
       
    </style>
</head>
<body style="background-color: rgb(31, 29, 29)">
    @include('messages')


    <div class="container m-4">
        <div class="mb--2 row">
            
            <div class="col-6">

                <a href="{{ url('home') }}" class="btn btn-success mx-4 ">Home</a>
            
                <a href="{{ url('website/create') }}" class="btn btn-primary mx-4 ">Add Projects</a>
            </div>

            <div class="col-6">
                <form action="{{ url('website/list') }}" class="row">
                    

                    <div class="col-8">
                        <input type="text" placeholder="Search" name="search" value="{{ $search }}" class="form-control">
     
                    </div>

                    <div class="col-4">
            
                        <button type="submit" class="btn btn-warning">Search</button>
                    </div>
                    
                </form>
            </div>

        </div>

        
    </div>

    <div class="container mt-4" style="background-color: rgb(212, 180, 107)">

        

        <table class="table table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Project Title</th>
                    <th>Department</th>
                    <th>Languages</th>
                    <th>Description</th>
                    <th>Status</th>
                    <th>Created_at</th>
                    <th>Updated_at</th>
                    <th>Action</th>

                </tr>
            </thead>
            <tbody>
                @foreach ($project as $pro)

                    <tr>
                        <td scope="row">{{ $loop->iteration }}</td>
                        <td>{{ $pro->project_title }}</td>
                        <td>{{ $pro->department }}</td>
                        <td>{{ $pro->used_languages }}</td>
                        <td>{{ $pro->description }}</td>
                        <td>{{ $pro->status }}</td>
                        <td>{{ $pro->created_at }}</td>
                        <td>{{ $pro->updated_at }}</td>

                        <td>
                            <div class="btn-group">
                                <a href="{{ url('website/show/'.$pro->id) }}" class="btn btn-warning m-2">Show</a>
                                <a href="{{ url('website/edit/'.$pro->id) }}" class="btn btn-primary m-2">Edit</a>
                                <a href="{{ url('website/delete/'.$pro->id) }}" class="btn btn-danger m-2">Delete</a>
                                
                            </div>
                            
                        </td>
                    </tr>
                    
                @endforeach
                
            </tbody>
        </table>
        {{ $project->appends(['search'=>$search])->links('pagination::bootstrap-5') }}
    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>

</body>
</html>
