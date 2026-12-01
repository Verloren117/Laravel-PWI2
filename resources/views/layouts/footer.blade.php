<style>
    body {
        min-height: 100vh;
        display: flex;
        flex-direction: column;
    }

    .content-wrapper {
        flex: 1;
        /* mendorong footer ke bawah */
    }

    .footer {
        height: 50px;
        width: 100%;
        background-color: aqua;
        text-align: center;
        line-height: 50px;
    }
</style>
<div class="content-wrapper">
    {{-- ISI KONTEN, termasuk @yield('content') --}}
</div>

<div class="footer">
    <span>Copyright S1TRM</span>
</div>