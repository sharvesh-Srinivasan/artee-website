export const socialLinks = [
  { href: "#", className: "social-facebook", iconClass: "icon-fb" },
  { href: "#", className: "social-twiter", iconClass: "icon-x" },
  { href: "#", className: "social-instagram", iconClass: "icon-instagram" },
  { href: "#", className: "social-tiktok", iconClass: "icon-tiktok" },
  { href: "#", className: "social-amazon", iconClass: "icon-amazon" },
  { href: "#", className: "social-pinterest", iconClass: "icon-pinterest" },
];

// This function generates footer links dynamically
export function getFooterLinks(routes) {
  return [
    {
      heading: "Infomation",
      items: [
        { label: "Home", href: routes.home || "/", isLink: true },
        { label: "Shop", href: routes.shop, isLink: true },
        { label: "Blog", href: routes.blog, isLink: true },
        { label: "Contact us", href: routes.contact, isLink: true },
        { label: "My Account", href: routes.myAccount, isLink: true },
      ],
    },
    {
      heading: "Pages",
      items: [
        { label: "About Us", href: routes.about, isLink: true },
        { label: "Order Tracking", href: routes.orderTracking, isLink: true },
        { label: "Terms of Use", href: routes.termOfUse, isLink: true },
        { label: "Customer Feedback", href: routes.customerFeedback, isLink: true },
      ],
    },
  ];
}
