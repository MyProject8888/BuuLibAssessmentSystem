import '../css/app.css';
import 'flowbite';
import { createIcons, icons } from 'lucide';
import ApexCharts from 'apexcharts';
import 'flowbite';
// QR library (installed via npm)
import QRCode from 'qrcode';
window.QRLib = QRCode;

// Expose lucide globally for backward compatibility
window.lucide = {
  createIcons: (options = {}) => {
    createIcons({ icons, attrs: { 'stroke-width': 1.5 }, ...options });
  }
};

// สร้าง helper ให้เรียกใหม่จากที่อื่นได้
window.recreateLucide = () => {
  try {
    createIcons({ icons, attrs: { 'stroke-width': 1.5 } });
  } catch (e) {
    // silent
  }
};

// เรียกครั้งแรกเมื่อ DOM โหลดเสร็จ
document.addEventListener('DOMContentLoaded', () => {
  createIcons({ icons, attrs: { 'stroke-width': 1.5 } });
});

window.ApexCharts = ApexCharts;