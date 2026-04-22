<x-layout>
<style>
    /* Guud ahaan bogga */
    body {
        background-color: #f4f7f6;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    /* Weelka dhexe (Container) */
    .container {
        width: 100%;
        max-width: 400px;
        margin: 100px auto;
        background: #ffffff;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }

    h3 {
        text-align: center;
        color: #333;
        margin-bottom: 25px;
        font-size: 24px;
    }

    /* Habaynta Input-yada */
    label {
        display: block;
        margin-bottom: 8px;
        color: #555;
        font-weight: 600;
    }

    input[type="email"],
    input[type="password"] {
        width: 100%;
        padding: 12px;
        margin-bottom: 20px;
        border: 1px solid #ddd;
        border-radius: 8px;
        box-sizing: border-box; /* Waxay hubinaysaa in padding-ku uusan ballaca khalkhal gelin */
        transition: border-color 0.3s;
    }

    input:focus {
        border-color: #4A90E2;
        outline: none;
    }

    /* Badhanka Submit-ka */
    button[type="submit"] {
        width: 100%;
        padding: 12px;
        background-color: #4A90E2;
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 16px;
        font-weight: bold;
        cursor: pointer;
        transition: background-color 0.3s;
    }

    button[type="submit"]:hover {
        background-color: #357ABD;
    }

    /* Qaladaadka (Errors) haddii ay jiraan */
    .error-list {
        background: #fee2e2;
        color: #dc2626;
        padding: 10px;
        border-radius: 8px;
        margin-bottom: 15px;
        font-size: 14px;
    }
</style>
    <div class="container">
        <h3>Login</h3>
        
        <form action="{{ route('login') }}" method="POST">
            
            @csrf

            <label for="email">Email</label>
            <input type="email" name="email" id="email" required><br>

            <label for="password">Password</label>
            <input type="password" name="password" id="password" required><br>

            <button type="submit">Login</button>
        </form>
    </div>
</x-layout>