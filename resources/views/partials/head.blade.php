<link rel="icon" href="{{ asset('images/pup-logo.png') }}">
<script src="https://cdn.tailwindcss.com"></script>
<script>
// PUP colors: maroon (pup) and gold
tailwind.config = { theme: { extend: { colors: {
  pup:  {50:'#fdf3f3',100:'#fbe4e4',200:'#f5c4c4',300:'#e99a9a',400:'#d46262',500:'#b83030',600:'#9a1010',700:'#800000',800:'#660000',900:'#4a0000'},
  gold: {50:'#fffbe6',100:'#fff3b8',200:'#ffe680',300:'#ffdd4d',400:'#ffd700',500:'#e6b800',600:'#bf9600',700:'#8c6e00'} } } } }
</script>
<style>
body{font-family:Inter,system-ui,sans-serif}html{scroll-behavior:smooth}
input:focus,select:focus,textarea:focus{outline:2px solid #e6b800;border-color:#800000}
/* PUP images: campus photo behind the heroes and the login panel, PUP pillars behind the login page */
.pup-hero{background-image:linear-gradient(90deg,rgba(74,0,0,.93),rgba(128,0,0,.72)),url('{{ asset('images/pup-campus.jpg') }}');background-size:cover;background-position:center;color:#fff}
.pup-side{background-image:linear-gradient(160deg,rgba(74,0,0,.88),rgba(128,0,0,.58) 55%,rgba(40,0,0,.92)),url('{{ asset('images/pup-campus.jpg') }}');background-size:cover;background-position:center}
.pup-page{background-image:linear-gradient(rgba(74,0,0,.74),rgba(40,0,0,.86)),url('{{ asset('images/pup-pillars.jpg') }}');background-size:cover;background-position:center;background-attachment:fixed}
</style>
