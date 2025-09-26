<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CRUD LARAVEL </title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>
    
    <div class="container text-center">
      <div class="row">
        <div class="col s12">
               
        <h1>Ajouter u n etudiant </h1>
<hr>
@if (session ('status'))
   <div class="alert alert-success">
    {{ session('status') }}
   </div>

@endif

@foreach ( $errors->all() as $error)
<ul>
  @foreach ($errors->all() as $error)
  <li class="alert alert-danger"> {{ $error }}</li>
  @endforeach
</ul>
@endforeach
 <form  action="/ajouter/traitement" method="POST" class="form-group">
   @csrf
      <div class="form-group">
        <label for="Nom" >Nom</label>
        <input type="text" class="form-control" id="Nom"  name="nom">
    </div>
      
      <div class="form-group">
        <label for="Prenom">Prenom</label>
        <input type="text" class="form-control" id="Prenom"  name="prenom">
    </div>

        <div class="form-group">
            <label for="Classe" >Classe</label>
            <input type="text" class="form-control" id="Classe"  name="classe">
    </div>
    <br>
    <button type="submit" class="btn btn-primary">Ajouter un etudiant</button>
      <br> <br>
    <a href="/etudiant" class="btn btn-danger"> Revienr à liste ses etudiants</a>
 </form> 

            
    </div>
    
  </div>
</div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>