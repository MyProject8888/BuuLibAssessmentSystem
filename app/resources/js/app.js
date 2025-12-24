import '../css/app.css';
import 'flowbite';
import { createIcons, icons } from 'lucide';
import ApexCharts from 'apexcharts';
import 'flowbite';
// QR library (installed via npm)
import QRCode from 'qrcode';
window.QRLib = QRCode;

// สร้าง helper ให้เรียกใหม่จากที่อื่นได้
window.recreateLucide = () => {
  try {
    createIcons({ icons });
  } catch (e) {
    // silent
  }
};

// เรียกครั้งแรกเมื่อ DOM โหลดเสร็จ
document.addEventListener('DOMContentLoaded', () => {
  createIcons({ icons });
});

window.ApexCharts = ApexCharts;