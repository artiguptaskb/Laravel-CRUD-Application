<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laravel Crud Opeartions</title>
    <link rel="stylesheet" href="{{asset('assets/css/bootstrap.css')}}">
</head>

<body>

    <div class="bg-light">
        <div class="p-3 mb-2 bg-dark text-white">
            <div class="container">
                <div class="h3">LARAVEL 6.0 CRUD APPLICATION</div>
            </div>

        </div>

    </div>

    <div class="container">
        <div class="row">
            <div class="col-md-12 text-end  mb-3">
                <a href="{{route('article.add')}}" class="btn btn-primary ">ADD</a>
            </div>
            @if(session('msg'))
            <div class="col-md-12">
                <div class="alert alert-success">{{session('msg')}}</div>
            </div>
            @endif

            @if(session('errormsg'))
            <div class="col-md-12">
                <div class="alert alert-success">{{session('errormsg')}}</div>
            </div>
            @endif
        </div>

        <div class="row ">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h5> Article / List</h5>
                    </div>
                    <div class="card-body">
                        <table class="table">
                            <thead class="table-dark">
                                <tr>
                                    <th>ID</th>
                                    <th>Title</th>
                                    <th>Author</th>
                                    <th>Description</th>
                                    <th>Created At</th>
                                    <th width="100">Edit</th>
                                    <th width="100">Delete
                                    </th>
                                </tr>
                            </thead>

                            @if($articles)
                            @foreach($articles as $article)
                            <tr>

                                <td>{{$article->id}}</td>
                                <td>{{$article->title}}</td>
                                <td>{{$article->author}}</td>
                                <td>{{$article->description}}</td>
                                <td>{{$article->created_at}}</td>
                                <td><a href="{{url('articles/edit/'.$article->id)}}" class="btn btn-primary">Edit</a></td>
                                <td><a href="{{url('articles/delete')}}/{{$article->id}}" onclick="deleteArticle();" class="btn btn-danger">Delete</a></td>
                            </tr>
                            @endforeach
                            @else

                            <tr>
                                <td colspan="6">Articles not added yet.</td>
                            </tr>
                            @endif


                        </table>
                    </div>
                </div>
            </div>

        </div>

    </div>


</body>

</html>



<script>
    function deleteArticle(id) {
        if (confirm('Are you sure want to delete this article?')) {
            window.location.href = "{{url('articles/delete')}}/" + id;

        };
    }
</script>