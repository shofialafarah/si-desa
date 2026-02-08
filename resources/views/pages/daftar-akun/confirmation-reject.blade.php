<!-- Modal -->
<div class="modal fade" id="confirmationReject-{{ $item->id }}" tabindex="-1" aria-labelledby="confirmationRejectLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form action="/permintaan-akun/approval/{{ $item->id }}" method="post">
            @csrf
            @method('POST')
            <div class="modal-content" style="border-radius: 20px">
                <div class="modal-header" style="background: linear-gradient(135deg, #ff6b35 0%, #f7931e 50%, #ffd700 100%);">
                    <h4 class="modal-title fs-5 text-white" id="confirmationRejectLabel">Konfirmasi Non-aktif</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="for" value="deactivate">
                    <span>Apakah Anda yakin akan menonaktifkan akun ini?</span>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-outline-danger">Ya!</button>
                </div>
            </div>
        </form>
    </div>
</div>