<x-layout>
    <style>
.register{
    background-color:black;
   color:white;
   padding:1rem 2rem;
   display: inline;
   
}
.container{
    display:flex;
    flex-direction:column;
    gap:2rem;
}
.btn{
    background-color:cyan;
    padding:0.5rem  3rem;
    color:white;
    margin-top:2rem;
}
form{
    background-color:white;
    display:flex;
     flex-direction:column;

}
       
    </style>
 <div class="container">
     <div class="register">Register</div>
     @if ($errors->any())
    <div style="color: red;">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
    <form action="{{route ('register')}}"  method="POST">
        @csrf
        <label for="form-lebal">Name</label>
        <input type="text"  name="name" required ><br>
        <label for="form-lebal">Email</label>
        <input type="email" name="email" required><br>
        <label for="form-label">password</label>
        <input type="password" name="password" required><br>
         <button class="btn"type="submit">submit</button>
    </form>
   
 </div>
</x-layout>
