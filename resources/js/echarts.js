import * as echarts from 'echarts/core';
import { LineChart } from 'echarts/charts';
import { BarChart } from 'echarts/charts';
import { SVGRenderer } from 'echarts/renderers';
import { GridComponent, TooltipComponent } from "echarts/components";
import { UniversalTransition } from "echarts/features";

echarts.use([
    LineChart,
    BarChart,
    SVGRenderer,
    GridComponent,
    TooltipComponent,
    UniversalTransition,
]);

window.GenericEcharts = function (target, options) {
    const isDarkMode = document.querySelector('html').classList.contains('dark');
    const chart = echarts.init(target, isDarkMode ? 'dark' : null, { renderer: 'svg' });
    const opts = {
        backgroundColor: 'transparent',
        grid: {
            top: 30,
            bottom: 30,
            left: 40,
            right: 20,
            backgroundColor: '#ff0000',
            borderColor: '#ff0000',
            borderWidth: 5
        },
        tooltip: {
            show: true
        },
        ...(JSON.parse(window.atob(options)))
    };
    chart.setOption(opts);
}
