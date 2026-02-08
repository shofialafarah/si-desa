<!-- Modal -->
<div class="modal fade" id="confirmationApprove-{{ $item->id }}" tabindex="-1"
    aria-labelledby="confirmationApproveLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form action="/permintaan-akun/approval/{{ $item->id }}" method="post">
            @csrf
            @method('POST')
            <div class="modal-content" style="border-radius: 20px;">
                <div class="modal-header" style="background: linear-gradient(135deg, #ff6b35 0%, #f7931e 50%, #ffd700 100%);">
                    <h4 class="modal-title fs-5 text-white" id="confirmationApproveLabel">Konfirmasi Setujui</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="for" value="approve">
                    <span>Apakah Anda yakin akan menyetujui data ini?</span>

                    @if ($penduduk->count() > 0)
                        <div class="form-group mt-3">
                            <label for="penduduk_id">-- Pilih Penduduk --</label>
                            <select name="penduduk_id" id="penduduk_id" class="form-control">
                                <option value="">Tidak ada</option>
                                @foreach ($penduduk as $item)
                                    <option value="{{ $item->id }}">{{ $item->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                    @else
                        <p class="text-danger mt-3">Tidak ada data penduduk yang tersedia (semua penduduk sudah
                            terhubung dengan akun)</p>
                    @endif
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-success">Ya, setuju!</button>
                </div>
            </div>
        </form>
    </div>
</div>
