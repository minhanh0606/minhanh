<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>SMARTNEWS - Phân loại tin tức</title>
  <link rel="stylesheet" href="style.css" />

  <style>
/* TEST: nếu thấy nền xanh dương thì CSS file đang bị không load */
body { background: linear-gradient(180deg,#1a6bd6 0%, #05345f 100%) !important; }
.hero .brand { color: #fff !important; text-shadow: 0 6px 18px rgba(0,0,0,0.7) !important; }
</style>

</head>
<body>
  <main class="page">

    <header class="hero">
      <h1 class="brand">SMARTNEWS</h1>
      <h1 class="subtitle">PHÂN LOẠI TIN TỨC THÔNG MINH</h1>

      <!-- Robot -->
      <div class="robot">
        <img src="assets/img/robot.png" alt="robot">
      </div>
    </header>

    <section class="panel form-panel">
      <form id="newsForm" action="classify.php" method="post">

        <label class="lbl">Tiêu đề bài báo</label>
        <input name="title" class="inp short" placeholder="Tiêu đề..." />

        <label class="lbl">Nội dung bài báo</label>
        <textarea name="content" class="inp large" placeholder="Nội dung..." rows="6"></textarea>

        <label class="lbl">Chọn mô hình phân loại</label>
        <select name="model" class="inp short">
          <option value="keyword">Keyword (mô phỏng)</option>
          <option value="nb">Naive Bayes</option>
          <option value="lr">Logistic Regression</option>
          <option value="svm">SVM - Support Vector Machine</option>
        </select>

        <div class="actions">
          <button type="submit" class="btn-3d">Phân loại ngay</button>
        </div>
      </form>
    </section>

    <section class="panel result-panel">
      <h3 class="result-title">KẾT QUẢ PHÂN LOẠI</h3>

      <div class="result-box">
        <div class="scores" id="scores"></div>

        <div class="prediction">
          <div class="pred-label">Nhãn dự đoán:</div>
          <div id="predText" class="pred-text">—</div>
        </div>
      </div>
    </section>
  </main>

  <script>
    document.querySelector("form").addEventListener("submit", async function(e){
      e.preventDefault();

      let formData = new FormData(this);
      let res = await fetch("classify.php", { method: "POST", body: formData });
      let data = await res.json();

      document.getElementById("scores").innerHTML = "";

      data.classes.forEach(c => {
        let row = `
        <div class="score-row">
          <div class="score-name">${c.name}</div>
          <div class="score-bar-wrap">
            <div class="score-bar" style="width:${c.confidence}%;"></div>
          </div>
          <div class="score-percent">${c.confidence}%</div>
        </div>
        `;
        document.getElementById("scores").innerHTML += row;
      });

      document.getElementById("predText").innerText = data.prediction;
    });
  </script>
</body>
</html>
