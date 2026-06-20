"use client";

import React, { useState } from "react";

const colorOptionsDefault = [
  { id: "values-red-0", value: "Red", color: "red" },
  { id: "values-blue-1", value: "Blue", color: "blue" },
  { id: "values-green-2", value: "Green", color: "green" }
];

export default function ColorSelect({
  activeColor = "",
  setActiveColor,
  colorOptions = colorOptionsDefault,
}) {
  const [activeColorDefault, setActiveColorDefault] = useState("gray");

  const handleSelectColor = (value) => {
    if (setActiveColor) {
      setActiveColor(value);
    } else {
      setActiveColorDefault(value);
    }
  };

  return (
    <div className="variant-picker-item">
      <div className="variant-picker-label mb_12">
        Colors:
       <span
  className="text-title variant-picker-label-value value-currentColor"
  style={{ textTransform: "capitalize" }}
>
  {activeColor ||
    (colorOptions.length > 0 ? colorOptions[0].value : activeColorDefault)}
</span>

      </div>
      <div className="variant-picker-values">
        {colorOptions.map(({ id, value, color }) => (
          <React.Fragment key={id}>
            <input
              id={id}
              type="radio"
              readOnly
              checked={
                activeColor ? activeColor == color : activeColorDefault == color
              }
            />
            <label
              onClick={() => {
                handleSelectColor(color);
              }}
              className={`hover-tooltip tooltip-bot radius-60 color-btn ${
                activeColor
                  ? activeColor == color
                    ? "active"
                    : ""
                  : activeColorDefault == color
                  ? "active"
                  : ""
              }`}
              htmlFor={id}
            >
              <span className={`btn-checkbox bg-color-${color}`} />
              <span className="tooltip">{value}</span>
            </label>
          </React.Fragment>
        ))}
      </div>
    </div>
  );
}
