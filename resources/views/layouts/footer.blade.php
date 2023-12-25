{{-- footer --}}
<footer>
    <div class="wrapper">
      <small>&copy;2023 <strong>Sidney Cadahia</strong>, All Rights Reserved</small>
      <nav class="footer-nav">
        @auth
            <a href="{{route('logout')}}">Logout</a>
        @endauth
        @guest
            <a href="{{route('login')}}">Login</a>
            {{-- register --}}
            <a href="{{route('register')}}">Register</a>
        @endguest
        {{-- <a href="#">Terms of Use</a>
        <a href="#">Privacy</a> --}}
      </nav>
    </div>
  </footer>


