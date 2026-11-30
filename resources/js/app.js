import {
    Chart,
    RadarController,
    RadialLinearScale,
    PointElement,
    LineElement,
    Filler,
    Tooltip,
    Legend,
    BarController,
    BarElement,
    CategoryScale,
    LinearScale,
    LineController,
} from 'chart.js';

// ลงทะเบียนองค์ประกอบของ Chart.js สำหรับ Radar/Spider Chart และกราฟสถิติต่างๆ
Chart.register(
    RadarController,
    RadialLinearScale,
    PointElement,
    LineElement,
    Filler,
    Tooltip,
    Legend,
    BarController,
    BarElement,
    CategoryScale,
    LinearScale,
    LineController
);

window.Chart = Chart;
