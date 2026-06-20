"use client";
import React from "react";

export default function ReviewSorting({ selectedOption, onSelect }) {
  return (
    <div className="tf-dropdown-sort" data-bs-toggle="dropdown">
      <div className="btn-select">
        <span className="text-sort-value">{selectedOption}</span>
        <span className="icon icon-arrow-down" />
      </div>
      <div className="dropdown-menu">
        {["Most Recent", "Oldest", "Most Popular"].map((option) => (
          <div
            key={option}
            className={`select-item ${selectedOption === option ? "active" : ""}`}
            onClick={() => onSelect(option)}
            style={{ cursor: "pointer" }}
          >
            <span className="text-value-item">{option}</span>
          </div>
        ))}
      </div>
    </div>
  );
}
