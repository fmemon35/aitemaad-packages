<style>
.wide-table{
    min-width:1600px;
}

/* floating scroll */
.floating-scroll-bar{
    position: fixed;
    height: 12px;
    overflow-x: auto;
    overflow-y: hidden;
    background:#e5e7eb;
    z-index:9999;
}

/* page ka scroll block na ho */
body{
    padding-bottom:18px;
}
</style>
<!-- Core JS -->
<script src="{{ asset('assets/global/js/jquery-3.6.0.min.js') }}"></script>
<script src="{{ asset('assets/global/js/bootstrap.bundle.min.js') }}"></script>

<!-- Select2 -->
<script src="{{ asset('assets/admin/js/vendor/select2.min.js') }}"></script>

<!-- App JS -->
<script src="{{ asset('assets/admin/js/app.js') }}"></script>

<!-- CUSTOM PAGE SCRIPTS -->
@yield('scripts')
<script>
document.getElementById('toggleSidebar').addEventListener('click', function () {
    document.body.classList.toggle('sidebar-collapsed');
});
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {

    let toggleBtn = document.getElementById('sidebarToggle');

    if (toggleBtn) {
        toggleBtn.addEventListener('click', function () {
            document.body.classList.toggle('sidebar-collapsed');
        });
    }

});
</script>
<script>
/* =================================================
   GLOBAL ANTI DOUBLE SUBMIT SYSTEM
   ================================================= */

document.querySelectorAll('form').forEach(function(form){

    form.addEventListener('submit', function(){

        let btn = form.querySelector('.prevent-double-submit');

        if(btn){

            if(btn.disabled){
                return false;
            }

            btn.disabled = true;
            btn.dataset.oldText = btn.innerText;
            btn.innerText = 'Saving...';
        }
    });

});
</script>
<script>
$(document).on('click','.open-edit-modal',function(){

    // modal title
    $('#modalTitle').text($(this).data('title'));

    // form action
    $('#universalEditForm').attr('action', $(this).data('action'));

    // fields data
    let fields = $(this).data('fields');

    let html = '';

    $.each(fields,function(name,value){

        // hidden id field
        if(name === 'vendor_id'){
            html += `<input type="hidden" name="${name}" value="${value}">`;
        }else{
            html += `
                <input class="form-control mb-2"
                       name="${name}"
                       value="${value ?? ''}"
                       placeholder="${name.replace('_',' ')}">
            `;
        }
    });

    $('#modalBody').html(html);

    $('#universalEditModal').modal('show');
});
</script>
<script>
window.addEventListener("load", function () {

    const wrap = document.querySelector('.floating-scroll-wrap');
    if(!wrap) return;

    const table = wrap.querySelector('table');
    if(!table) return;

    let bar = document.createElement('div');
    bar.className = 'floating-scroll-bar';

    let inner = document.createElement('div');
    inner.style.height = "1px";

    bar.appendChild(inner);
    document.body.appendChild(bar);

    function setup(){

        // only show if overflow exists
        if(table.scrollWidth <= wrap.clientWidth){
            bar.style.display="none";
            return;
        }

        const rect = wrap.getBoundingClientRect();

        bar.style.display="block";
        bar.style.left = rect.left + "px";
        bar.style.width = rect.width + "px";
        bar.style.bottom = "0px";

        inner.style.width = table.scrollWidth + "px";
        bar.scrollLeft = wrap.scrollLeft;
    }

    // sync scroll
    bar.addEventListener("scroll", ()=>{
        wrap.scrollLeft = bar.scrollLeft;
    });

    wrap.addEventListener("scroll", ()=>{
        bar.scrollLeft = wrap.scrollLeft;
    });

    window.addEventListener("resize", setup);
    window.addEventListener("scroll", setup);

    setup();
});
</script>
</body>
</html>