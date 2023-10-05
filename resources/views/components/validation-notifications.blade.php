@if (session('success'))
    <script>
        Toastify({
            text: `{{ session('success') }}`,
            duration: 5000
        }).showToast();
    </script>
@endif
@if (session('error'))
    <script>
        Toastify({
            text: `{{ session('error') }}`,
            duration: 10000,
            style: {
                background: "linear-gradient(90deg, rgba(250,43,43,1) 0%, rgba(252,133,69,1) 100%)",
            },
        }).showToast();
    </script>
@endif

@if ($errors->any())
    @php
        $errorUlInner = '';
        foreach ($errors->all() as $value) {
            $errorUlInner .= "<li>{$value}</li>";
        }
        $errorHtmlAcl = '<p><strong>Something went wrong</strong></p>';
        $errorHtmlAcl .= "<ul>{$errorUlInner}</ul>";
    @endphp
    <script>
        const errorNode = document.createElement("div");
        errorNode.innerHTML = `{!! $errorHtmlAcl !!}`
        Toastify({
            node: errorNode,
            duration: 5000,
            style: {
                background: "linear-gradient(90deg, rgba(250,43,43,1) 0%, rgba(252,133,69,1) 100%)",
            },
        }).showToast();
    </script>
@endif
