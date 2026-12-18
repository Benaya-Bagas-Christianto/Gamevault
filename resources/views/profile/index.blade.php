@extends('layouts.app')
@section('title', 'Profil Saya')

@push('styles')
<link href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css" rel="stylesheet">
<style>
.profile-modal {
    position: fixed;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background: rgba(0,0,0,0.85);
    z-index: 99999;
    display: none;
    align-items: center;
    justify-content: center;
    pointer-events: all;
}
.profile-modal.active {
    display: flex !important;
}
.modal-box {
    background: #111111;
    border: 1px solid rgba(118, 185, 0, 0.5);
    padding: 30px;
    border-radius: 4px;
    max-width: 420px;
    width: 90%;
    position: relative;
    box-shadow: 0 0 40px rgba(118,185,0,0.15);
}
.modal-close {
    position: absolute;
    top: 15px; right: 15px;
    background: none;
    border: none;
    color: #757575;
    font-size: 20px;
    cursor: pointer;
    z-index: 1;
}

.mobile-history-list {
    display: none;
}

/* Mobile Responsive Adjustments */
@media (max-width: 768px) {
    .profile-section-wrap {
        padding-top: 20px !important;
        padding-bottom: 32px !important;
        margin-bottom: 24px !important;
    }
    .layout-sidebar {
        display: flex !important;
        flex-direction: column !important;
        width: 100%;
        gap: 16px;
    }
    .layout-sidebar > .card {
        width: 100% !important;
        min-width: 0 !important;
        box-sizing: border-box;
        overflow: hidden;
        padding: 18px 16px;
    }
    .modal-box {
        padding: 20px 18px;
        width: 92%;
    }
    .profile-tabs-container {
        flex-wrap: wrap !important;
        overflow-x: visible;
        padding-bottom: 8px;
        border-bottom: 1px solid var(--c-hairline);
        gap: 8px !important;
    }
    .pill-tab {
        flex: 1 1 calc(50% - 8px);
        text-align: center;
        padding: 8px !important;
        font-size: 0.8rem;
    }
    .desktop-history-table {
        display: none !important;
    }
    .mobile-history-list {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }
    .mobile-history-card {
        background: var(--c-surface-soft);
        border: 1px solid var(--c-hairline);
        padding: 14px;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    .mobile-history-head {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 8px;
        padding-bottom: 8px;
        border-bottom: 1px solid rgba(255,255,255,0.06);
    }
    .mobile-history-order {
        font-size: 0.85rem;
        font-weight: 800;
        color: var(--c-ink);
        word-break: break-all;
    }
    .mobile-history-meta {
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 0.8rem;
        color: var(--c-mute);
    }
    .mobile-history-total {
        font-size: 1rem;
        font-weight: 800;
        color: var(--c-primary);
    }
    .mobile-history-actions {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 8px;
        padding-top: 8px;
        border-top: 1px dashed var(--c-hairline);
    }
    .mobile-history-actions button {
        width: 100%;
        justify-content: center;
    }
    .email-flex-wrap {
        flex-direction: column !important;
        align-items: stretch !important;
    }
    .email-flex-wrap button {
        width: 100% !important;
    }
}
</style>
@endpush

@section('content')
<div class="container section profile-section-wrap" style="margin-bottom: 100px;">
  <div class="layout-sidebar">
    <!-- Sidebar / Avatar -->
    <div class="card text-center">
      <div style="position:relative;width:150px;height:150px;margin:0 auto 16px">
        <img id="avatar-preview" src="{{ $user->avatar_url }}" style="width:150px;height:150px;border-radius: 50%;object-fit:cover;border:3px solid var(--c-primary)">
        <label for="avatar-input" style="position:absolute;bottom:5px;right:5px;width:40px;height:40px;background:var(--c-primary);color:#000;border-radius: 50%;display:flex;align-items:center;justify-content:center;cursor:pointer;border:3px solid #fff">
          <i class="fa fa-camera"></i>
        </label>
        <input type="file" id="avatar-input" accept="image/*" style="display:none">
      </div>
      <h2 class="t-heading-sm">{{ $user->name }}</h2>
      <p class="text-mute t-caption-sm mt-xs">{{ $user->email }}</p>
      
      <div class="mt-md" style="font-size:12px;color:var(--c-mute)">
        Bergabung sejak {{ $user->created_at->format('M Y') }}

      </div>
      
      @if($user->isAdmin())
      @php $profileAdminRefundCount = \App\Models\TransactionDetail::where('refund_status', 'requested')->count(); @endphp
      <div class="mt-md">
        <a href="{{ route('admin.dashboard') }}" 
           class="btn" 
           style="width:100%; border-radius: 0; border: 1px solid var(--c-primary); color: var(--c-primary); background: transparent; transition: all 0.2s; justify-content:{{ $profileAdminRefundCount > 0 ? 'space-between' : 'center' }}; padding:0 16px;"
           onmouseover="this.style.background='var(--c-primary)'; this.style.color='#000'; const b=this.querySelector('.admin-btn-badge'); if(b){b.style.background='rgba(0,0,0,0.2)'; b.style.borderColor='#000'; b.style.color='#000';}"
           onmouseout="this.style.background='transparent'; this.style.color='var(--c-primary)'; const b=this.querySelector('.admin-btn-badge'); if(b){b.style.background='rgba(118,185,0,0.22)'; b.style.borderColor='rgba(118,185,0,0.65)'; b.style.color='var(--c-primary)';}">
          <span style="display:inline-flex; align-items:center; gap:8px;">
            <i class="fa-solid fa-shield-halved"></i> Admin Panel
          </span>
          @if($profileAdminRefundCount > 0)
            <span class="admin-btn-badge" style="display:inline-flex; align-items:center; justify-content:center; min-width:22px; height:22px; padding:0 6px; border-radius:9999px; background:rgba(118,185,0,0.22); border:1px solid rgba(118,185,0,0.65); color:var(--c-primary); font-size:11px; font-weight:800; line-height:1;">{{ $profileAdminRefundCount }}</span>
          @endif
        </a>
      </div>
      @endif
    </div>

    <!-- Main Content -->
    <div class="card">
      <div class="flex gap-md mb-lg profile-tabs-container" style="border-bottom:1px solid var(--c-hairline)">
        <button class="pill-tab active" data-tab="info">Info Profil</button>
        <button class="pill-tab" data-tab="password">Ubah Password</button>
        <button class="pill-tab" data-tab="keamanan">Keamanan PIN</button>
        <button class="pill-tab" data-tab="history">Riwayat Pembelian</button>
      </div>

      <!-- Tab Info -->
      <div id="tab-info" class="tab-content">
        <form action="{{ route('profile.update') }}" method="POST" style="max-width:400px">
          @csrf
          <div class="form-group">
            <label class="form-label">Nama Lengkap</label>
            <input type="text" name="name" class="form-control" value="{{ $user->name }}" required>
          </div>
          
          <div class="form-group" style="margin-top:16px;">
            <label class="form-label">Email</label>
            <div class="flex gap-sm email-flex-wrap">
              <input type="email" class="form-control" value="{{ $user->email }}" disabled style="background:var(--c-surface-soft)">
              <button
                id="btn-ganti-email"
                type="button"
                class="btn btn-outline"
                style="white-space:nowrap; flex-shrink:0;"
                onclick="openEmailModal()"
              >Ganti Email</button>
            </div>
          </div>

          <button type="submit" class="btn btn-primary" style="margin-top:8px;">Simpan Perubahan</button>
        </form>
      </div>
      <!-- Tab Password -->
      <div id="tab-password" class="tab-content" style="display:none">
        <h3 class="t-heading-sm mb-sm">Ubah Password</h3>
        <p class="text-mute" style="font-size:0.85rem;margin-bottom:20px;">Masukkan password saat ini kamu, lalu buat password baru yang kuat. Jika lupa password, gunakan fitur <a href="{{ route('password.request') }}" style="color:var(--c-primary);font-weight:600;">Lupa Password</a>.</p>
        <form id="form-password" style="max-width:400px">
          <div class="form-group">
            <label class="form-label">Password Saat Ini</label>
            <div style="position:relative">
              <input type="password" id="pw_current" name="current_password" class="form-control" required style="padding-right:40px;">
              <button type="button" onclick="toggleVisibility('pw_current', this)" aria-label="Tampilkan/Sembunyikan Password Saat Ini" style="position:absolute; right:12px; top:50%; transform:translateY(-50%); background:none; border:none; color:var(--c-mute); cursor:pointer;">
                <i class="fas fa-eye"></i>
              </button>
            </div>
          </div>
          <div class="form-group">
            <label class="form-label">Password Baru</label>
            <div style="position:relative">
              <input type="password" id="pw_new" name="password" class="form-control" required placeholder="Minimal 8 karakter" style="padding-right:40px;">
              <button type="button" onclick="toggleVisibility('pw_new', this)" aria-label="Tampilkan/Sembunyikan Password Baru" style="position:absolute; right:12px; top:50%; transform:translateY(-50%); background:none; border:none; color:var(--c-mute); cursor:pointer;">
                <i class="fas fa-eye"></i>
              </button>
            </div>
          </div>
          <div class="form-group">
            <label class="form-label">Konfirmasi Password Baru</label>
            <div style="position:relative">
              <input type="password" id="pw_confirm" name="password_confirmation" class="form-control" required style="padding-right:40px;">
              <button type="button" onclick="toggleVisibility('pw_confirm', this)" aria-label="Tampilkan/Sembunyikan Konfirmasi Password" style="position:absolute; right:12px; top:50%; transform:translateY(-50%); background:none; border:none; color:var(--c-mute); cursor:pointer;">
                <i class="fas fa-eye"></i>
              </button>
            </div>
          </div>
          <button type="submit" class="btn btn-primary" id="btn-password">Lanjut & Kirim OTP</button>
        </form>
      </div>

      <!-- Tab Keamanan PIN -->
      <div id="tab-keamanan" class="tab-content" style="display:none">
        <h3 class="t-heading-sm mb-sm">Ubah PIN Transaksi</h3>
        <p class="text-mute" style="font-size:0.85rem;margin-bottom:20px;">Ubah PIN 6 digit kamu. PIN digunakan saat mengunduh invoice dan verifikasi transaksi.</p>
        <form id="form-pin" style="max-width:400px">
          <div class="form-group">
            <div class="flex-between">
              <label class="form-label">PIN Saat Ini</label>
              <button type="button" onclick="requestPinOtp()" style="background:none; border:none; color:var(--c-primary); font-size:0.85rem; cursor:pointer; text-decoration:underline; padding:0;">Lupa PIN?</button>
            </div>
            <div style="position:relative">
              <input id="old_pin" type="password" name="old_pin" class="form-control" placeholder="6 Digit Angka" maxlength="6" pattern="[0-9]{6}" inputmode="numeric" required style="padding-right:40px;">
              <button type="button" onclick="toggleVisibility('old_pin', this)" style="position:absolute; right:12px; top:50%; transform:translateY(-50%); background:none; border:none; color:var(--c-mute); cursor:pointer;">
                <i class="fas fa-eye"></i>
              </button>
            </div>
          </div>
          <div class="form-group">
            <label class="form-label">PIN Baru</label>
            <div style="position:relative">
              <input id="new_pin" type="password" name="new_pin" class="form-control" placeholder="6 Digit Angka" maxlength="6" pattern="[0-9]{6}" inputmode="numeric" required style="padding-right:40px;">
              <button type="button" onclick="toggleVisibility('new_pin', this)" style="position:absolute; right:12px; top:50%; transform:translateY(-50%); background:none; border:none; color:var(--c-mute); cursor:pointer;">
                <i class="fas fa-eye"></i>
              </button>
            </div>
            <div style="font-size: 13px; color: var(--c-mute); margin-top: 8px;">Catatan: PIN tidak boleh berurutan (123456) atau angka berulang (111111, 121212).</div>
          </div>
          <div class="form-group">
            <label class="form-label">Konfirmasi PIN Baru</label>
            <div style="position:relative">
              <input id="new_pin_confirmation" type="password" name="new_pin_confirmation" class="form-control" placeholder="6 Digit Angka" maxlength="6" pattern="[0-9]{6}" inputmode="numeric" required style="padding-right:40px;">
              <button type="button" onclick="toggleVisibility('new_pin_confirmation', this)" style="position:absolute; right:12px; top:50%; transform:translateY(-50%); background:none; border:none; color:var(--c-mute); cursor:pointer;">
                <i class="fas fa-eye"></i>
              </button>
            </div>
          </div>
          <button type="submit" class="btn btn-primary" id="btn-pin">Lanjut & Kirim OTP</button>
        </form>
      </div>

      <!-- Tab History -->
      <div id="tab-history" class="tab-content" style="display:none">
        @if($transactions->isEmpty())
          <p class="text-mute">Belum ada riwayat pembelian.</p>
        @else
          <div class="table-wrap desktop-history-table">
            <table>
              <thead>
                <tr>
                  <th>Order ID</th>
                  <th>Tanggal</th>
                  <th>Item</th>
                  <th>Total</th>
                  <th>Status</th>
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody>
                @foreach($transactions as $t)
                  <tr>
                    <td><strong>{{ $t->order_id }}</strong></td>
                    <td>{{ ($t->paid_at ?? $t->created_at)->format('d M Y') }}</td>
                    <td>{{ $t->details->count() }} Game</td>
                    <td>Rp {{ number_format($t->total_amount, 0, ',', '.') }}</td>
                    <td>
                      <span class="status status-{{ strtolower($t->status) }}" id="status-{{ $t->id }}" data-id="{{ $t->id }}" data-status="{{ strtolower($t->status) }}">
                        {{ strtoupper($t->status) }}
                      </span>
                    </td>
                    <td>
                      <div class="flex gap-sm align-center history-actions">
                        <button class="btn btn-outline btn-sm" onclick="showDetail({{ $t->id }})">Detail</button>
                        @if($t->status === 'success' || $t->status === 'paid' || $t->status === 'refunded')
                          <button type="button" class="btn btn-outline btn-sm" onclick="openInvoiceModal({{ $t->id }})">Invoice</button>
                        @endif
                      </div>
                    </td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>

          <div class="mobile-history-list">
            @foreach($transactions as $t)
              <div class="mobile-history-card">
                <div class="mobile-history-head">
                  <div class="mobile-history-order">{{ $t->order_id }}</div>
                  <span class="status status-{{ strtolower($t->status) }}">{{ strtoupper($t->status) }}</span>
                </div>
                <div class="mobile-history-meta">
                  <span><i class="far fa-calendar-alt" style="margin-right:4px;"></i>{{ ($t->paid_at ?? $t->created_at)->format('d M Y') }} &bull; {{ $t->details->count() }} Game</span>
                  <span class="mobile-history-total">Rp {{ number_format($t->total_amount, 0, ',', '.') }}</span>
                </div>
                <div class="mobile-history-actions">
                  <button type="button" class="btn btn-outline btn-sm" onclick="showDetail({{ $t->id }})">Detail</button>
                  @if($t->status === 'success' || $t->status === 'paid' || $t->status === 'refunded')
                    <button type="button" class="btn btn-outline btn-sm" onclick="openInvoiceModal({{ $t->id }})">Invoice</button>
                  @endif
                </div>
              </div>
            @endforeach
          </div>
        @endif
      </div>
    </div>
  </div>
</div>

<!-- Cropper Overlay -->
<div class="cropper-overlay" id="cropper-overlay" style="display:none">
  <h3 class="t-heading-md" style="color:#fff">Sesuaikan Avatar</h3>
  <div class="cropper-container">
    <img id="cropper-image" src="" style="max-width:100%">
  </div>
  <div class="flex gap-md">
    <button class="btn btn-outline-dark" onclick="cancelCrop()">Batal</button>
    <button class="btn btn-primary" onclick="saveCrop()">Simpan Avatar</button>
  </div>
</div>

<!-- Email Modal -->
<div id="emailModal" class="profile-modal">
    <div class="modal-box">
        <button class="modal-close" onclick="closeModal('emailModal')"><i class="fas fa-times"></i></button>
        <h3 class="t-heading-sm mb-sm">Ganti Email</h3>
        <p class="text-mute mb-md" style="font-size:0.85rem">Masukkan alamat email baru Anda. Kami akan mengirimkan OTP ke email LAMA Anda untuk verifikasi.</p>
        <form id="form-email">
            <div class="form-group">
                <label class="form-label">Email Baru</label>
                <input type="email" id="new_email" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary" id="btn-email" style="width:100%">Kirim OTP ke Email Lama</button>
        </form>
    </div>
</div>

<!-- Universal OTP Modal -->
<div id="otpModal" class="profile-modal">
    <div class="modal-box text-center">
        <button class="modal-close" onclick="closeModal('otpModal')"><i class="fas fa-times"></i></button>
        <div id="otp-header">
            <div style="font-size:40px; color:var(--c-primary); margin-bottom:15px;"><i class="fas fa-shield-alt"></i></div>
            <h3 class="t-heading-sm mb-sm">Verifikasi Keamanan</h3>
            <p class="text-mute mb-md" style="font-size:0.85rem">Masukkan 6 digit kode OTP yang baru saja kami kirimkan ke email Anda.</p>
        </div>
        <form id="form-otp">
            <input type="hidden" id="otp-action">
            <div class="form-group">
                <input type="text" id="otp_code" class="form-control text-center" style="font-size:24px; letter-spacing:10px; font-weight:bold" maxlength="6" required autocomplete="off" inputmode="numeric" oninput="document.getElementById('otp-error-msg').style.display='none'">
            </div>
            <!-- Error message shown inline, without closing modal -->
            <div id="otp-error-msg" style="display:none; background:rgba(220,38,38,0.12); border:1px solid rgba(220,38,38,0.4); border-left:3px solid #dc2626; color:#fca5a5; padding:10px 14px; font-size:13px; margin-bottom:12px; text-align:left;">
                <i class="fas fa-exclamation-circle" style="margin-right:6px;"></i><span></span>
            </div>
            <button type="submit" class="btn btn-primary" id="btn-otp" style="width:100%">Verifikasi & Simpan</button>
        </form>
        <div id="otp-success-state" style="display:none; text-align:center; padding: 10px 0;">
            <div style="font-size:50px; color:var(--c-primary); margin-bottom:15px;"><i class="fas fa-check-circle"></i></div>
            <h3 class="t-heading-sm mb-sm" style="color:var(--c-primary)">Berhasil!</h3>
            <p class="text-mute mb-md" id="otp-success-msg-text" style="font-size:0.9rem; line-height:1.5;">Tindakan berhasil dilakukan.</p>
            <button type="button" class="btn btn-primary" style="width:100%" onclick="location.reload()">OK</button>
        </div>
    </div>
</div>

<!-- Reset PIN Modal -->
<div id="resetPinModal" class="profile-modal">
    <div class="modal-box">
        <button class="modal-close" onclick="closeModal('resetPinModal')"><i class="fas fa-times"></i></button>
        <h3 class="t-heading-sm mb-sm">Buat PIN Baru</h3>
        <p class="text-mute mb-md" style="font-size:0.85rem">Silakan masukkan PIN transaksi Anda yang baru.</p>
        <form id="form-reset-pin">
            <div class="form-group">
                <label class="form-label">PIN Baru (6 Digit Angka)</label>
                <div style="position:relative">
                    <input type="password" id="reset_new_pin" class="form-control" maxlength="6" pattern="[0-9]{6}" inputmode="numeric" required style="padding-right:40px">
                    <button type="button" onclick="toggleVisibility('reset_new_pin', this)" style="position:absolute; right:12px; top:50%; transform:translateY(-50%); background:none; border:none; color:var(--c-mute); cursor:pointer;"><i class="fas fa-eye"></i></button>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Konfirmasi PIN Baru</label>
                <div style="position:relative">
                    <input type="password" id="reset_new_pin_confirmation" class="form-control" maxlength="6" pattern="[0-9]{6}" inputmode="numeric" required style="padding-right:40px">
                    <button type="button" onclick="toggleVisibility('reset_new_pin_confirmation', this)" style="position:absolute; right:12px; top:50%; transform:translateY(-50%); background:none; border:none; color:var(--c-mute); cursor:pointer;"><i class="fas fa-eye"></i></button>
                </div>
            </div>
            <button type="submit" class="btn btn-primary" id="btn-reset-pin" style="width:100%">Simpan PIN Baru</button>
        </form>
        <div id="reset-pin-success-state" style="display:none; text-align:center; padding: 10px 0;">
            <div style="font-size:50px; color:var(--c-primary); margin-bottom:15px;"><i class="fas fa-check-circle"></i></div>
            <h3 class="t-heading-sm mb-sm" style="color:var(--c-primary)">Berhasil!</h3>
            <p class="text-mute mb-md" id="reset-pin-success-msg-text" style="font-size:0.9rem; line-height:1.5;">PIN berhasil diubah.</p>
            <button type="button" class="btn btn-primary" style="width:100%" onclick="location.reload()">OK</button>
        </div>
    </div>
</div>

<!-- Transaction Detail Modal -->
<div id="modalDetail" class="profile-modal" onclick="if(event.target===this) closeModalDetail()">
    <div class="modal-box" style="max-width: 560px; max-height: 85vh; overflow-y: auto;">
        <button class="modal-close" onclick="closeModalDetail()"><i class="fas fa-times"></i></button>
        <h3 class="t-heading-sm mb-md"><i class="fas fa-receipt text-primary"></i> Detail Transaksi</h3>
        <div id="detailContent">
            <p class="text-mute">Loading...</p>
        </div>
    </div>
</div>

<!-- Invoice PIN Modal (Struk Pembayaran Langsung) -->
<div id="invoiceModal" class="profile-modal" onclick="if(event.target===this) closeModal('invoiceModal')">
    <div class="modal-box">
        <button class="modal-close" onclick="closeModal('invoiceModal')"><i class="fas fa-times"></i></button>
        <h3 class="t-heading-sm mb-sm"><i class="fas fa-lock text-primary"></i> Unduh Struk Pembayaran</h3>
        <p class="text-mute mb-md" style="font-size:0.85rem">Masukkan 6 digit PIN keamanan akun Anda untuk mengunduh struk pembayaran lengkap transaksi ini.</p>
        <form id="form-invoice-pin">
            <input type="hidden" id="invoice_order_id">
            <div class="form-group">
                <input type="password" id="invoice_pin" class="form-control text-center" style="font-size:24px; letter-spacing:10px; font-weight:bold" maxlength="6" pattern="[0-9]{6}" inputmode="numeric" placeholder="••••••" required autocomplete="one-time-code">
                <p id="profile-invoice-error" style="color:var(--c-error); font-size:0.82rem; margin-top:8px; display:none;"></p>
            </div>
            <button type="submit" class="btn btn-primary" id="btn-invoice-submit" style="width:100%">Download Invoice</button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>
<script>
let otpPendingData = {};

function openEmailModal() {
    const m = document.getElementById('emailModal');
    if(m) {
        m.style.cssText = 'display:flex !important; pointer-events:all !important;';
        m.classList.add('active');
    }
}
function closeModal(id) {
    const m = document.getElementById(id);
    if(m) {
        m.style.display = 'none';
        m.classList.remove('active');
        
        // Reset state for OTP modal if closed
        if(id === 'otpModal') {
            const form = document.getElementById('form-otp');
            const header = document.getElementById('otp-header');
            const success = document.getElementById('otp-success-state');
            const error = document.getElementById('otp-error-msg');
            const input = document.getElementById('otp_code');
            if(form) form.style.display = 'block';
            if(header) header.style.display = 'block';
            if(success) success.style.display = 'none';
            if(error) error.style.display = 'none';
            if(input) input.value = '';
        }
        
        // Reset state for Reset PIN modal if closed
        if(id === 'resetPinModal') {
            const form = document.getElementById('form-reset-pin');
            const success = document.getElementById('reset-pin-success-state');
            if(form) {
                form.style.display = 'block';
                form.reset();
            }
            if(success) success.style.display = 'none';
        }
    }
}

function requestPinOtp() {
    const btn = event.target;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Loading...';
    btn.disabled = true;

    const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    fetch('/profile/ajax/pin/forgot-otp', {
        method: 'POST',
        headers: {'Content-Type': 'application/json', 'X-CSRF-TOKEN': token},
    })
    .then(r => r.json())
    .then(data => {
        btn.innerHTML = 'Lupa PIN?';
        btn.disabled = false;
        if(data.status === 'success') {
            document.getElementById('otp-action').value = 'forgot_pin';
            document.getElementById('otp_code').value = '';
            var _om=document.getElementById('otpModal');if(_om){_om.style.cssText='display:flex !important;pointer-events:all !important;';}
        } else {
            showToast('error', 'Gagal', data.message || 'Error');
        }
    }).catch(e => {
        btn.innerHTML = 'Lupa PIN?';
        btn.disabled = false;
        showToast('error', 'Gagal', 'Terjadi kesalahan jaringan.');
    });
}

function toggleVisibility(inputId, btn) {
    const input = document.getElementById(inputId);
    if(!input) return;
    const icon = btn.querySelector('i');
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
        icon.style.color = 'var(--c-primary)';
    } else {
        input.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
        icon.style.color = 'var(--c-mute)';
    }
}

function showDetail(id) {
    var _mdm=document.getElementById('modalDetail');if(_mdm){_mdm.style.cssText='display:flex !important;pointer-events:all !important;';}
    document.getElementById('detailContent').innerHTML = '<p class="text-mute">Loading...</p>';

    fetch(`/profile/orders/${id}/detail`)
    .then(res => res.json())
    .then(data => {
        if (data.status === 'success') {
            let html = `
                <div class="mb-md">
                    <p><strong>Order ID:</strong> ${data.transaksi.id}</p>
                    <p><strong>Tanggal:</strong> ${data.transaksi.created_at}</p>
                    <p><strong>Status:</strong> <span class="status status-${data.transaksi.status.toLowerCase()}">${data.transaksi.status.toUpperCase()}</span></p>
                </div>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Game</th>
                                <th>Harga</th>
                            </tr>
                        </thead>
                        <tbody>
            `;
            data.items.forEach(item => {
                const imgSrc = item.image ? (item.image.startsWith('http') ? item.image : '/storage/' + item.image) : '/img/logo.png';
                html += `
                    <tr>
                        <td>
                            <div class="flex gap-sm align-center">
                                <img src="${imgSrc}" style="width:40px;height:20px;object-fit:cover;border-radius: 0;">
                                <span>${item.name} ${item.is_refunded ? '<span class="status status-failed" style="padding:2px 4px;font-size:10px;">Refunded</span>' : ''}</span>
                            </div>
                        </td>
                        <td>Rp ${new Intl.NumberFormat('id-ID').format(item.harga_saat_beli)}</td>
                    </tr>
                `;
            });
            html += `
                        </tbody>
                    </table>
                </div>
            `;
            document.getElementById('detailContent').innerHTML = html;
        }
    });
}

function closeModalDetail() {
    const md = document.getElementById('modalDetail');
    if(md) md.style.display = 'none';
}

function openInvoiceModal(id) {
    const im = document.getElementById('invoiceModal');
    if(im) {
        im.style.cssText='display:flex !important;pointer-events:all !important;';
        document.getElementById('invoice_order_id').value = id;
        const pinEl = document.getElementById('invoice_pin');
        const errEl = document.getElementById('profile-invoice-error');
        if (pinEl) {
            pinEl.value = '';
            setTimeout(() => pinEl.focus(), 120);
        }
        if (errEl) {
            errEl.style.display = 'none';
            errEl.textContent = '';
        }
    }
}

// ---------------- DOM CONTENT LOADED ----------------
document.addEventListener('DOMContentLoaded', function() {
    const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    // Ganti Email Button
    const btnGantiEmail = document.getElementById('btn-ganti-email');
    if(btnGantiEmail) {
        btnGantiEmail.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            const modal = document.getElementById('emailModal');
            if(modal) {
                modal.style.cssText = 'display:flex !important; pointer-events:all !important;';
                modal.classList.add('active');
            } else {
                showToast('error', 'Gagal', 'emailModal not found in DOM');
            }
        });
    }


    // Password Form
    const fp = document.getElementById('form-password');
    if(fp) {
        fp.addEventListener('submit', function(e) {
            e.preventDefault();
            const btn = document.getElementById('btn-password');
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses...';
            btn.disabled = true;

            otpPendingData = {
                current_password: document.getElementById('pw_current').value,
                password: document.getElementById('pw_new').value,
                password_confirmation: document.getElementById('pw_confirm').value,
            };

            fetch('/profile/ajax/password/send-otp', {
                method: 'POST',
                headers: {'Content-Type': 'application/json', 'X-CSRF-TOKEN': token},
                body: JSON.stringify(otpPendingData)
            })
            .then(r => r.json())
            .then(data => {
                btn.innerHTML = 'Lanjut & Kirim OTP';
                btn.disabled = false;
                if(data.status === 'success') {
                    document.getElementById('otp-action').value = 'password';
                    document.getElementById('otp_code').value = '';
                    var _om=document.getElementById('otpModal');if(_om){_om.style.cssText='display:flex !important;pointer-events:all !important;';}
                } else {
                    showToast('error', 'Gagal', data.message || 'Error');
                }
            }).catch(e => {
                btn.innerHTML = 'Lanjut & Kirim OTP';
                btn.disabled = false;
                showToast('error', 'Gagal', 'Gagal terhubung ke server');
            });
        });
    }

    // PIN Form
    const fpin = document.getElementById('form-pin');
    if(fpin) {
        fpin.addEventListener('submit', function(e) {
            e.preventDefault();
            const btn = document.getElementById('btn-pin');
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses...';
            btn.disabled = true;

            otpPendingData = {
                old_pin: document.getElementById('old_pin').value,
                new_pin: document.getElementById('new_pin').value,
                new_pin_confirmation: document.getElementById('new_pin_confirmation').value,
            };

            fetch('/profile/ajax/pin/send-otp', {
                method: 'POST',
                headers: {'Content-Type': 'application/json', 'X-CSRF-TOKEN': token},
                body: JSON.stringify(otpPendingData)
            })
            .then(r => r.json())
            .then(data => {
                btn.innerHTML = 'Lanjut & Kirim OTP';
                btn.disabled = false;
                if(data.status === 'success') {
                    document.getElementById('otp-action').value = 'pin';
                    document.getElementById('otp_code').value = '';
                    var _om=document.getElementById('otpModal');if(_om){_om.style.cssText='display:flex !important;pointer-events:all !important;';}
                } else {
                    if (typeof showToast === 'function') showToast('error', 'Gagal', data.message || 'Terjadi kesalahan.');
                }
            }).catch(e => {
                btn.innerHTML = 'Lanjut & Kirim OTP';
                btn.disabled = false;
                if (typeof showToast === 'function') showToast('error', 'Gagal', 'Terjadi kesalahan jaringan.');
            });
        });
    }

    // Email Form
    const fem = document.getElementById('form-email');
    if(fem) {
        fem.addEventListener('submit', function(e) {
            e.preventDefault();
            const btn = document.getElementById('btn-email');
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mengirim OTP...';
            btn.disabled = true;

            otpPendingData = {
                new_email: document.getElementById('new_email').value
            };

            fetch('/profile/ajax/email/send-old-otp', {
                method: 'POST',
                headers: {'Content-Type': 'application/json', 'X-CSRF-TOKEN': token},
                body: JSON.stringify(otpPendingData)
            })
            .then(r => r.json())
            .then(data => {
                btn.innerHTML = 'Kirim OTP ke Email Lama';
                btn.disabled = false;
                if(data.status === 'success') {
                    closeModal('emailModal');
                    document.getElementById('otp-action').value = 'email';
                    document.getElementById('otp_code').value = '';
                    var _om=document.getElementById('otpModal');if(_om){_om.style.cssText='display:flex !important;pointer-events:all !important;';}
                } else {
                    if (typeof showToast === 'function') showToast('error', 'Gagal', data.message || 'Terjadi kesalahan.');
                }
            }).catch(e => {
                btn.innerHTML = 'Kirim OTP ke Email Lama';
                btn.disabled = false;
                if (typeof showToast === 'function') showToast('error', 'Gagal', 'Terjadi kesalahan jaringan.');
            });
        });
    }

    // OTP Form
    const fotp = document.getElementById('form-otp');
    if(fotp) {
        fotp.addEventListener('submit', function(e) {
            e.preventDefault();
            const btn = document.getElementById('btn-otp');
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memverifikasi...';
            btn.disabled = true;

            const action = document.getElementById('otp-action').value;
            const code = document.getElementById('otp_code').value;
            otpPendingData.code = code;

            let url = '';
            if(action === 'password') url = '/profile/ajax/password/verify-and-update';
            if(action === 'pin') url = '/profile/ajax/pin/verify-and-update';
            if(action === 'email') url = '/profile/ajax/email/verify-and-update';
            if(action === 'forgot_pin') url = '/profile/ajax/pin/forgot-verify';

            fetch(url, {
                method: 'POST',
                headers: {'Content-Type': 'application/json', 'X-CSRF-TOKEN': token},
                body: JSON.stringify(otpPendingData)
            })
            .then(r => r.json())
            .then(data => {
                btn.innerHTML = 'Verifikasi & Simpan';
                btn.disabled = false;
                if(data.status === 'success') {
                    if (action === 'forgot_pin') {
                        closeModal('otpModal');
                        var _rpm=document.getElementById('resetPinModal');if(_rpm){_rpm.style.cssText='display:flex !important;pointer-events:all !important;';}
                        return;
                    }
                    // Transform to success state
                    const form = document.getElementById('form-otp');
                    const header = document.getElementById('otp-header');
                    const success = document.getElementById('otp-success-state');
                    const msgText = document.getElementById('otp-success-msg-text');
                    
                    if (form) form.style.display = 'none';
                    if (header) header.style.display = 'none';
                    if (success) success.style.display = 'block';
                    if (msgText) msgText.textContent = data.message || 'Berhasil verifikasi OTP.';
                } else {
                    // Show error inside OTP modal area without closing it
                    const otpError = document.getElementById('otp-error-msg');
                    if(otpError) {
                        const span = otpError.querySelector('span');
                        if(span) span.textContent = data.message || 'Kode OTP salah atau kedaluwarsa.';
                        otpError.style.display = 'block';
                    } else {
                        if (typeof showToast === 'function') showToast('error', 'Gagal', data.message || 'Kode OTP salah.');
                    }
                }
            }).catch(e => {
                btn.innerHTML = 'Verifikasi & Simpan';
                btn.disabled = false;
                if (typeof showToast === 'function') showToast('error', 'Gagal', 'Terjadi kesalahan jaringan.');
            });
        });
    }

    // Reset PIN Form
    const freset = document.getElementById('form-reset-pin');
    if(freset) {
        freset.addEventListener('submit', function(e) {
            e.preventDefault();
            const btn = document.getElementById('btn-reset-pin');
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menyimpan...';
            btn.disabled = true;

            const new_pin = document.getElementById('reset_new_pin').value;
            const new_pin_confirmation = document.getElementById('reset_new_pin_confirmation').value;

            fetch('/profile/ajax/pin/reset', {
                method: 'POST',
                headers: {'Content-Type': 'application/json', 'X-CSRF-TOKEN': token},
                body: JSON.stringify({ new_pin, new_pin_confirmation })
            })
            .then(r => r.json())
            .then(data => {
                btn.innerHTML = 'Simpan PIN Baru';
                btn.disabled = false;
                if(data.status === 'success') {
                    // Transform to success state
                    const form = document.getElementById('form-reset-pin');
                    const success = document.getElementById('reset-pin-success-state');
                    const msgText = document.getElementById('reset-pin-success-msg-text');
                    
                    if (form) form.style.display = 'none';
                    if (success) success.style.display = 'block';
                    if (msgText) msgText.textContent = data.message || 'PIN berhasil diubah.';
                } else {
                    if (typeof showToast === 'function') showToast('error', 'Gagal', data.message || 'Gagal mengubah PIN');
                }
            }).catch(e => {
                btn.innerHTML = 'Simpan PIN Baru';
                btn.disabled = false;
                if (typeof showToast === 'function') showToast('error', 'Gagal', 'Terjadi kesalahan jaringan.');
            });
        });
    }

    // Invoice Form (Full Transaction Receipt via InvoiceController)
    const finvoice = document.getElementById('form-invoice-pin');
    if(finvoice) {
        finvoice.addEventListener('submit', async function(e) {
            e.preventDefault();
            const btn = document.getElementById('btn-invoice-submit');
            const errEl = document.getElementById('profile-invoice-error');
            const trxId = document.getElementById('invoice_order_id').value;
            const pinEl = document.getElementById('invoice_pin');
            const pin = pinEl.value;

            if (pin.length !== 6 || !/^\d{6}$/.test(pin)) {
                if (errEl) {
                    errEl.textContent = 'PIN harus 6 digit angka.';
                    errEl.style.display = 'block';
                }
                return;
            }

            if (errEl) errEl.style.display = 'none';
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses...';
            btn.disabled = true;

            try {
                const formData = new FormData();
                formData.append('pin', pin);
                formData.append('_token', token);

                const response = await fetch(`/invoice/${trxId}/download`, {
                    method: 'POST',
                    body: formData,
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                });

                if (response.ok && (response.headers.get('content-type') || '').includes('application/pdf')) {
                    const disposition = response.headers.get('content-disposition') || '';
                    const filenameMatch = disposition.match(/filename\*?=(?:UTF-8'')?["']?([^"';]+)["']?/i);
                    const filename = filenameMatch ? decodeURIComponent(filenameMatch[1]) : `invoice-${trxId}.pdf`;

                    const blob = await response.blob();
                    const url = window.URL.createObjectURL(blob);
                    const a = document.createElement('a');
                    a.href = url;
                    a.download = filename;
                    document.body.appendChild(a);
                    a.click();
                    document.body.removeChild(a);
                    window.URL.revokeObjectURL(url);

                    closeModal('invoiceModal');
                    pinEl.value = '';
                    if (typeof showToast === 'function') showToast('success', 'Berhasil', 'Struk pembayaran berhasil diunduh.');
                } else {
                    const data = await response.json().catch(() => ({}));
                    if (errEl) {
                        errEl.textContent = data.message || 'PIN salah atau terjadi kesalahan.';
                        errEl.style.display = 'block';
                    }
                    pinEl.value = '';
                    pinEl.focus();
                }
            } catch (err) {
                if (errEl) {
                    errEl.textContent = 'Terjadi kesalahan jaringan. Silakan coba lagi.';
                    errEl.style.display = 'block';
                }
            } finally {
                btn.innerHTML = 'Download Invoice';
                btn.disabled = false;
            }
        });
    }

    // Tabs logic
    const tabs = document.querySelectorAll('.pill-tab');
    const tabContents = document.querySelectorAll('.tab-content');

    function activateTab(tabName) {
      tabs.forEach(t => t.classList.remove('active'));
      tabContents.forEach(c => c.style.display = 'none');
      const targetTab = document.querySelector(`.pill-tab[data-tab="${tabName}"]`);
      if(targetTab) {
        targetTab.classList.add('active');
        const tabContent = document.getElementById('tab-' + tabName);
        if(tabContent) {
          tabContent.style.display = 'block';
        }
      }
    }

    window.activateTab = activateTab;

    if (window.location.hash) {
      const hashTab = window.location.hash.substring(1);
      if (document.querySelector(`.pill-tab[data-tab="${hashTab}"]`)) {
        activateTab(hashTab);
      }
    }

    tabs.forEach(tab => {
      tab.addEventListener('click', function(e) {
        e.preventDefault();
        const tabName = this.dataset.tab;
        activateTab(tabName);
        window.location.hash = tabName;
      });
    });

    // Avatar cropper
    let cropper = null;
    const avatarInput = document.getElementById('avatar-input');
    const overlay = document.getElementById('cropper-overlay');
    const cropperImage = document.getElementById('cropper-image');

    if (avatarInput) {
        avatarInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if(file) {
              const reader = new FileReader();
              reader.onload = function(event) {
                cropperImage.src = event.target.result;
                overlay.style.display = 'flex';
                if(cropper) cropper.destroy();
                cropper = new Cropper(cropperImage, {
                  aspectRatio: 1,
                  viewMode: 1
                });
              };
              reader.readAsDataURL(file);
            }
        });
    }

    window.cancelCrop = function() {
        if(overlay) overlay.style.display = 'none';
        if(cropper) cropper.destroy();
        if(avatarInput) avatarInput.value = '';
    }

    window.saveCrop = function() {
        if(!cropper) return;
        const canvas = cropper.getCroppedCanvas({
          width: 300,
          height: 300
        });
        
        fetch('{{ route("profile.avatar") }}', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': token
          },
          body: JSON.stringify({
            avatar_base64: canvas.toDataURL('image/jpeg')
          })
        })
        .then(res => res.json())
        .then(data => {
          if(data.success) {
            document.getElementById('avatar-preview').src = data.avatar_url;
            window.cancelCrop();
            window.location.reload();
          }
        });
    }
});
</script>
@endpush
