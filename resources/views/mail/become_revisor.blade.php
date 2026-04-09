<!DOCTYPE html>
<html>
<head>
    <title>Diventa Revisore</title>
</head>
<body>
    <h1>Richiesta per diventare revisore</h1>
    <p>Ciao</p>
    <p>{{$user->name}} ha richiesto di diventare revisore.</p>
    <h3>I suoi dati: </h3>
    <p>Nome : {{$user->name}}</p>
    <p>Email : {{$user->email}}</p>
    <h4>Motivazione:</h4>
    <p>{{$user->motivation}}</p>
    <p>Per favore, clicca questo link se vuoi renderlo revisore:</p>
    <a href="{{route('revisor.make', compact('user'))}}">Clicca qui per rendere {{$user->name}} revisore</a>

</body>
</html>