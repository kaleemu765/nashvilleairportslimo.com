window.addEventListener("load", () => {
    const preloader = document.getElementById("preloader");
    preloader && setTimeout(() => {
        preloader.classList.add("hidden"),
            document.body.style.visibility = "visible"
    }, 200)
}), document.addEventListener("livewire:navigated", () => {
    const e = document.getElementById("preloader");
    e && e.classList.add("hidden")
}), document.addEventListener("livewire:navigate", () => {
    NProgress.start()
}), document.addEventListener("livewire:navigated", () => {
    NProgress.done();
    const e = document.getElementById("discount-modal");
    if (e) {
        const t = bootstrap.Modal.getInstance(e);
        t && t.hide(),
            e.classList.remove("show"),
            e.setAttribute("aria-hidden", "true"),
            e.style.display = "none";
        const o = document.querySelector(".modal-backdrop");
        o && o.parentNode.removeChild(o),
            document.body.classList.remove("modal-open"),
            document.body.style.overflow = "",
            document.body.style.paddingRight = ""
    }
}), document.addEventListener("livewire:navigation.failed", () => {
    NProgress.done()
}), NProgress.configure({
    showSpinner: !1,
    speed: 500,
    minimum: .1
}), document.addEventListener("DOMContentLoaded", () => {
    const e = window.location.pathname;
    if ("/book-online" === e) {
        const e = document.getElementById("discount-modal");
        if (e) {
            const t = bootstrap.Modal.getInstance(e);
            t && t.hide(),
                e.classList.remove("show"),
                e.setAttribute("aria-hidden", "true"),
                e.style.display = "none";
            const o = document.querySelector(".modal-backdrop");
            o && o.parentNode.removeChild(o),
                document.body.classList.remove("modal-open"),
                document.body.style.overflow = "",
                document.body.style.paddingRight = ""
        }
    } else $("#discount-modal").modal("show")
});

