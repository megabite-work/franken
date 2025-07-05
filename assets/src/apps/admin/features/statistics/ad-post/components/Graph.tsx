import React from "react";
import {
  BarChart,
  Bar,
  XAxis,
  YAxis,
  CartesianGrid,
  Tooltip,
  ResponsiveContainer,
} from "recharts";

const data = [
  { date: "23.01.2023", value: 3800 },
  { date: "24.01.2023", value: 3100 },
  { date: "25.01.2023", value: 3200 },
  { date: "26.01.2023", value: 2300 },
  { date: "27.01.2023", value: 3050 },
  { date: "28.01.2023", value: 3350 },
  { date: "29.01.2023", value: 1900 },
  { date: "30.01.2023", value: 2800 },
  { date: "31.01.2023", value: 1950 },
  { date: "01.02.2023", value: 2500 },
];

const Graph = () => {
  return (
    <div className="mt-6 p-6 flex flex-col gap-10 border border-input rounded-lg">
      <div className="flex items-center justify-between">
        <p className="font-semibold leading-none">Jami: 1 432</p>
        <p>23-yanvar, 2023 dan - 12-fevral, 2023 gacha</p>
      </div>
      <ResponsiveContainer width="100%" height={340}>
        <BarChart
          data={data}
          barSize={32}
        >
          <CartesianGrid strokeDasharray="3 3" stroke="#E6E9EB" vertical={false}/>
          <XAxis
            dataKey="date"
            tick={{ fill: "#898D8F", fontSize: 12 }}
            axisLine={false}
            tickLine={false}
          />
          <YAxis
            tick={{ fill: "#898D8F", fontSize: 12 }}
            axisLine={false}
            tickLine={false}
          />
          <Tooltip />
          <Bar
            dataKey="value"
            fill="#7A1241"
            radius={10}
          />
        </BarChart>
      </ResponsiveContainer>
    </div>
  );
};

export default Graph;
