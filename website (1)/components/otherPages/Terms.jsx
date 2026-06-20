"use client";

import { useEffect, useState } from "react";

const sectionIds = [
  "terms",
  "limitations",
  "revisions-and-errata",
  "site-terms",
  "risks",
];
const sections = [
  { id: 1, text: "Terms", scroll: "terms" },
  { id: 2, text: "Limitations", scroll: "limitations" },
  {
    id: 3,
    text: "Revisions and errata",
    scroll: "revisions-and-errata",
  },
  {
    id: 4,
    text: "Site terms of use modifications",
    scroll: "site-terms",
  },
  { id: 5, text: "Risks", scroll: "risks" },
];

export default function Terms() {
  const [activeSection, setActiveSection] = useState(sectionIds[0]);
  const [settings, setSettings] = useState(null);

  useEffect(() => {
    // Fetch settings API
    async function fetchSettings() {
      try {
        const res = await fetch(`${process.env.NEXT_PUBLIC_API_URL}/settings`);
        if (!res.ok) throw new Error("Failed to fetch settings");
        const data = await res.json();
        setSettings(data);
      } catch (error) {
        console.error("Error fetching settings:", error);
      }
    }
    fetchSettings();
  }, []);

  useEffect(() => {
    const observer = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            setActiveSection(entry.target.id);
          }
        });
      },
      { rootMargin: "-50% 0px" }
    );

    sectionIds.forEach((id) => {
      const element = document.getElementById(id);
      if (element) observer.observe(element);
    });

    return () => observer.disconnect();
  }, []);

  const handleClick = (id) => {
    document
      .getElementById(id)
      .scrollIntoView({ behavior: "smooth", block: "center" });
  };

  if (!settings) {
    return <p className="text-center">Loading terms...</p>;
  }

  return (
    <section className="flat-spacing">
      <div className="container">
        <div className="terms-of-use-wrap">
          {/* Left Sidebar Navigation */}
          <div className="left sticky-top">
            {sections.map(({ id, text, scroll }) => (
              <h6
                key={id}
                onClick={() => handleClick(scroll)}
                className={`btn-scroll-target ${
                  activeSection === scroll ? "active" : ""
                }`}
              >
                {id}. {text}
              </h6>
            ))}
          </div>

          {/* Right Content */}
          <div className="right">
            <h4 className="heading">Terms of use</h4>

            <div className="terms-of-use-item item-scroll-target" id="terms">
              <h5 className="terms-of-use-title">1. Terms</h5>
              <div className="terms-of-use-content">
                <p>{settings.terms_section_1_content}</p>
              </div>
            </div>

            <div
              className="terms-of-use-item item-scroll-target"
              id="limitations"
            >
              <h5 className="terms-of-use-title">2. Limitations</h5>
              <div className="terms-of-use-content">
                <p>{settings.terms_section_2_content}</p>
              </div>
            </div>

            <div
              className="terms-of-use-item item-scroll-target"
              id="revisions-and-errata"
            >
              <h5 className="terms-of-use-title">3. Revisions and Errata</h5>
              <div className="terms-of-use-content">
                <p>{settings.terms_section_3_content}</p>
              </div>
            </div>

            <div className="terms-of-use-item item-scroll-target" id="site-terms">
              <h5 className="terms-of-use-title">
                4. Site Terms of Use Modifications
              </h5>
              <div className="terms-of-use-content">
                <p>{settings.terms_section_4_content}</p>
              </div>
            </div>

            <div className="terms-of-use-item item-scroll-target" id="risks">
              <h5 className="terms-of-use-title">5. Risks</h5>
              <div className="terms-of-use-content">
                <p>{settings.terms_section_5_content}</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  );
}
