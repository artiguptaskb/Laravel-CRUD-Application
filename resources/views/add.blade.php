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
        </div>

        <div class="row ">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h5> Article / Add</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{url('/articles/add')}}" method="post" name="addArticle" id="addArticle">
                            @csrf
                            <div class="form-group">
                                <label for="">Title</label>
                                <input type="text" name="title" id="title" value="{{old('title')}}" class="form-control @error('title') is-invalid @enderror">
                                @error('title')
                                <div class="invalid-feedback">{{$message}}</div>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="">Description</label>
                                <textarea name="description" id="description" rows="10" cols="30" class="form-control  @error('description') is-invalid @enderror">{{ old('description') }}</textarea>
                                @error('description')
                                <div class="invalid-feedback">{{$message}}</div>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="">Author</label>
                                <input type="text" name="author" id="author" value="{{old('author')}}" class="form-control @error('author') is-invalid @enderror">
                                @error('author')
                                <div class="invalid-feedback">{{$message}}</div>
                                @enderror
                            </div>
                            <div class="form-group">
                                <!-- <label for="">Author</label> -->
                                <input type="submit" name="submit" value="Save Article" class=" btn btn-primary mt-4">
                            </div>

                        </form>
                    </div>
                </div>
            </div>

        </div>

    </div>


</body>

</html>