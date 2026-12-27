
<nav>
    @guest
        <a href="{{ route('register') }}">Register</a>
        <a href="{{ route('login') }}">Login</a>
    @endguest

    @auth
        <a href="{{ route('courses.index') }}">Courses</a>
        <a href="{{ route('students.index') }}">Students</a>

        <form action="{{ route('logout') }}" method="POST">
            @csrf            
            <button type="submit">Logout</button>
        </form>
    @endauth

    @auth
    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit">Logout</button>
    </form>
@endauth
</nav>
