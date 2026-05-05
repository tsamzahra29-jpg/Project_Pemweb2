<style>
    /* CARD */
    .card-custom {
        position: relative;
        background: #ffffff;
        border-radius: 12px;
        color: #1f2937;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        overflow: hidden;
    }

    /* BORDER ANIMASI KIRI & KANAN */
    .card-custom::before,
    .card-custom::after {
        content: "";
        position: absolute;
        top: 0;
        width: 4px;
        height: 100%;
        background: linear-gradient(180deg,
                #000000,
                #444,
                #000000);
        background-size: 100% 200%;
        animation: borderMove 3s linear infinite;
    }

    /* KIRI */
    .card-custom::before {
        left: 0;
    }

    /* KANAN */
    .card-custom::after {
        right: 0;
    }

    /* ANIMASI */
    @keyframes borderMove {
        0% {
            background-position: 0% 0%;
        }

        100% {
            background-position: 0% 200%;
        }
    }

    /* TITLE */
    .card-title {
        font-weight: 600;
    }

    /* TEXT */
    .card-text {
        font-size: 14px;
        color: #4b5563;
    }

    /* SMALL */
    small {
        color: #9ca3af;
    }

    /* IMAGE */
    .card-custom img {
        height: 100%;
        object-fit: cover;
        border-radius: 12px 0 0 12px;
    }

    /* HOVER */
    .card-custom:hover {
        transform: translateY(-4px);
        transition: 0.3s;
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.12);
    }

    /* BADGE */
    .badge-soft {
        background: #eef2ff;
        color: #4338ca;
        font-size: 12px;
        padding: 5px 10px;
        border-radius: 6px;
    }
</style>

<div class="container mt-3">

    <div class="card card-custom mb-3">
        <div class="row g-0">

            <!-- GAMBAR -->
            <div class="col-md-4">
                <img src="images/ka.jpeg" class="img-fluid h-100" alt="Foto Saya">
            </div>

            <!-- ISI -->
            <div class="col-md-8">
                <div class="card-body">

                    <h4 class="card-title">Halo, Saya Eka Ramadhani</h4>

                    <p class="card-text">
                        Saya adalah mahasiswa yang sedang belajar pengembangan web.
                        saya memiliki minat yang besar dalam dunia pendidikan dan dunia mental.
                    </p>

                    <p class="card-text">
                        Di website ini, saya akan menampilkan informasi tentang diri saya,
                        pengalaman, serta perjalanan studi saya.
                    </p>

                    <p class="card-text">
                        <small>Terakhir diperbarui: hari ini</small>
                    </p>

                </div>
            </div>

        </div>
    </div>

</div>