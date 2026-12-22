<dialog id="dialog-konfirmasi" class="m-auto w-[min(92vw,26rem)] rounded-2xl border border-line bg-white p-0 shadow-lift">
    <form method="dialog" class="p-6">
        <div class="mb-4 grid size-11 place-items-center rounded-full bg-danger-soft text-danger">
            <i class="fa-solid fa-triangle-exclamation"></i>
        </div>
        <h2 class="text-base font-semibold">Yakin?</h2>
        <p data-pesan class="mt-1.5 text-sm text-muted"></p>
        <div class="mt-6 flex justify-end gap-2">
            <button value="batal" class="btn btn-outline">Batal</button>
            <button value="ok" data-ok class="btn bg-danger text-white hover:bg-danger/90">Ya, lanjutkan</button>
        </div>
    </form>
</dialog>
