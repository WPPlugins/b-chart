let bchartSeletor = document.querySelector(".bChart");
let bchart = bchartSeletor.getContext("2d");
let bchartData = bchartSeletor.getAttribute("data-bchart");
bchartSeletor.removeAttribute("data-bchart");

const bchartData_obj = JSON.parse(bchartData);

initializeChart(bchartData_obj);

function initializeChart(bchartData_obj) {
  if (!bchartData_obj) {
    return false;
  }
  // Chart Option key
  const {
    chart_type,
    chart_grid_color,
    chart_label_color,
    chart_point_style,
    pointer_size,
    pointer_hover_radius,
    chart_title_opt,
    chart_subtitle_opt,
    chart_title,
    chart_subtitle,
    title_font_size,
    subtitle_font_size,
    title_color,
    subtitle_color,
    legend_position,
    legend_color,
    legend_pstyle,
    animation_type,
    animation_duration,
    animation_loop,
  } = bchartData_obj;

  // Data
  let labelName = bchartData_obj.chart_label_name;
  let labels = labelName.split(",");

  const dataSets = [];

  Object.values(bchartData_obj.data_chart_opt).map((data_item) => {
    let data = [];

    if (data_item.chart_datas) {
      Object.values(data_item.chart_datas).map((item) => {
        data.push(item.data);
      });
    }

    dataSets.push({
      data,
      backgroundColor: data_item.data_bg,
      borderColor: data_item.data_bder_color,
      borderWidth: parseInt(data_item.chart_border),
      label: data_item.chart_label,
      tension: 0.4,
      pointStyle: chart_point_style,
      hoverBorderWidth: parseInt(data_item.chart_border),
      pointRadius: pointer_size,
      pointHoverRadius: pointer_hover_radius,
    });
  });

  var myChart = new Chart(bchart, {
    type: chart_type || "line",
    data: {
      labels: labels,
      datasets: dataSets,
    },
    options: {
      animations: {
        tension: {
          duration: animation_duration,
          easing: animation_type,
          from: 0,
          to: 0.4,
          loop: animation_loop === "1",
        },
      },
      plugins: {
        legend: {
          position: legend_position || "top",
          labels: {
            usePointStyle: legend_pstyle === "1",
            color: legend_color,
          },
        },
        title: {
          display: chart_title_opt === "1",
          text: chart_title,
          color: title_color,
          font: {
            size: title_font_size || "40",
            family: "Roboto",
          },
          padding: {
            bottom: 10,
          },
        },
        subtitle: {
          display: chart_subtitle_opt === "1",
          text: chart_subtitle,
          color: subtitle_color,
          font: {
            size: subtitle_font_size || "20",
            family: "Roboto",
          },
          padding: {
            bottom: 15,
          },
        },
        tooltip: {
          position: "nearest",
          usePointStyle: false,
        },
      },

      scales: {
        x: {
          ticks: {
            color: chart_label_color,
          },
          grid: {
            color: chart_grid_color,
          },
        },
        y: {
          beginAtZero: true,
          ticks: {
            color: chart_label_color,
          },
          grid: {
            color: chart_grid_color,
          },
        },
      },
    },
  });
}
