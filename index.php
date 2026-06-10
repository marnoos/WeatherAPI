<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Aplikasi Cuaca</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <div class="container mt-5">

        <h2 class="mb-4">🌤 Cek Cuaca</h2>

        <div class="row mb-3">

            <div class="col-md-8">
                <input
                    type="text"
                    id="kota"
                    class="form-control"
                    placeholder="Masukkan nama kota">
            </div>

            <div class="col-md-4">
                <button
                    class="btn btn-primary w-100"
                    onclick="cekCuaca()">
                    Cari
                </button>
            </div>

        </div>

        <div id="hasil"></div>

    </div>

    <script>
        function cekCuaca() {

            let kota = document.getElementById("kota").value;

            if (kota === "") {
                alert("Masukkan nama kota");
                return;
            }

            document.getElementById("hasil").innerHTML =
                "<div class='alert alert-info'>Memuat data...</div>";

            fetch("weather.php?kota=" + encodeURIComponent(kota))
                .then(response => response.json())
                .then(data => {

                    let cuaca = data.list[0];

                    document.getElementById("hasil").innerHTML = `
            <div class="card">

                <div class="card-body">

                    <h3>${data.city.name}</h3>

                    <p>
                        <strong>Cuaca:</strong>
                        ${cuaca.weather[0].description}
                    </p>

                    <p>
                        <strong>Suhu:</strong>
                        ${cuaca.main.temprature} °C
                    </p>

                    <p>
                        <strong>Kelembaban:</strong>
                        ${cuaca.main.humidity} %
                    </p>

                    <p>
                        <strong>Angin:</strong>
                        ${cuaca.wind.speed} m/s
                    </p>

                    <img src="${cuaca.weather[0].icon}">

                </div>

            </div>
        `;

                })
                .catch(error => {

                    console.log(error);

                    document.getElementById("hasil").innerHTML =
                        "<div class='alert alert-danger'>Gagal mengambil data cuaca</div>";
                });

        }
    </script>

</body>

</html>