#  Dataset  : data_siswa.csv
#  Fitur    : nilai_rapor, tes_iq, potensi_ak, psikotes, prestasi
#  Label    : 1 = LAYAK akselerasi, 0 = TIDAK LAYAK

import pandas as pd
from sklearn.model_selection import train_test_split
from sklearn.ensemble import RandomForestClassifier
from sklearn.metrics import accuracy_score, classification_report
from sklearn.preprocessing import StandardScaler
import joblib

# 1. Load dataset
data = pd.read_csv("data_siswa.csv")

print("=" * 55)
print("  PRAKTIKUM 8 — SPK dengan Machine Learning")
print("  Seleksi Siswa Kelas Akselerasi SMA")
print("=" * 55)
print(f"\n[1] Dataset berhasil dimuat")
print(f"    Total data : {len(data)} siswa")
print(f"    LAYAK (1)  : {data['label'].sum()} siswa")
print(f"    TDK LAYAK  : {(data['label'] == 0).sum()} siswa")

# 2. Pisahkan fitur (X) dan label (y)
#    X = input ke model: 5 kriteria SAW (C1–C5)
#    y = output yang diprediksi: 0 atau 1
X = data[['nilai_rapor', 'tes_iq', 'potensi_ak', 'psikotes', 'prestasi']]
y = data['label']

print(f"\n[2] Fitur (X) : nilai_rapor, tes_iq, potensi_ak, psikotes, prestasi")
print(f"    Label  (y) : 1 = LAYAK, 0 = TIDAK LAYAK")

# 3. Scaling fitur agar skala seragam
#    nilai_rapor (70–100) vs tes_iq (100–140) vs psikotes (1–4)
#    beda skala → perlu normalisasi agar model tidak bias
scaler = StandardScaler()
X_scaled = scaler.fit_transform(X)

print(f"\n[3] StandardScaler diterapkan — skala 5 fitur diseragamkan")

# 4. Split data: 80% training, 20% testing
X_train, X_test, y_train, y_test = train_test_split(
    X_scaled, y, test_size=0.2, random_state=42, stratify=y
)

print(f"\n[4] Split data:")
print(f"    Training : {len(X_train)} data")
print(f"    Testing  : {len(X_test)} data")

# 5. Inisialisasi dan latih model Random Forest
#    n_estimators=100 : pakai 100 pohon keputusan
#    random_state=42  : agar hasil reproducible
model = RandomForestClassifier(n_estimators=100, random_state=42)
model.fit(X_train, y_train)

print(f"\n[5] Model Random Forest berhasil dilatih")
print(f"    Jumlah pohon : 100")

# 6. Evaluasi model
y_pred = model.predict(X_test)
akurasi = accuracy_score(y_test, y_pred)

print(f"\n[6] Evaluasi Model:")
print(f"    Akurasi : {akurasi * 100:.1f}%")
print(classification_report(y_test, y_pred,
      target_names=['Tidak Layak', 'Layak']))

# 7. Lihat fitur mana yang paling penting
importances = model.feature_importances_
fitur_names = ['nilai_rapor', 'tes_iq', 'potensi_ak', 'psikotes', 'prestasi']
bobot_saw   = [0.30, 0.25, 0.20, 0.15, 0.10]

print(f"[7] Feature Importance vs Bobot SAW:")
print(f"    {'Fitur':<25} {'Bobot SAW':>10} {'ML Importance':>14}")
print(f"    {'-'*50}")
for fname, bsaw, bimp in zip(fitur_names, bobot_saw, importances):
    print(f"    {fname:<25} {bsaw:>9.2f}  {bimp:>13.4f}")

# 8. Simpan model dan scaler untuk dipakai API
joblib.dump(model,  'model_siswa.pkl')
joblib.dump(scaler, 'scaler_siswa.pkl')

print(f"\n[8] Model dan scaler berhasil disimpan:")
print(f"    -> model_siswa.pkl")
print(f"    -> scaler_siswa.pkl")
print("\n" + "=" * 55)
print("  Training selesai!")
print("=" * 55 + "\n")