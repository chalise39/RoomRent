import { createBrowserRouter, redirect } from "react-router";
import Root from "./Root";
import { WebApp } from "./components/web/WebApp";
import { WebHome } from "./components/web/WebHome";
import { WebBrowse } from "./components/web/WebBrowse";
import { WebPropertyDetail } from "./components/web/WebPropertyDetail";
import { WebDashboard } from "./components/web/WebDashboard";
import { WebBuyCoins } from "./components/web/WebBuyCoins";
import { WebLogin } from "./components/web/WebLogin";
import { WebRegister } from "./components/web/WebRegister";
import { WebOTPVerify } from "./components/web/WebOTPVerify";
import { WebAccount } from "./components/web/WebAccount";
import { WebListProperty } from "./components/web/WebListProperty";
import { MobileApp } from "./components/mobile/MobileApp";
import { AdminApp } from "./components/admin/AdminApp";
import { AdminOverview } from "./components/admin/AdminOverview";
import { AdminProperties } from "./components/admin/AdminProperties";
import { AdminUsers } from "./components/admin/AdminUsers";
import { AdminTransactions } from "./components/admin/AdminTransactions";
import { AdminAnalytics } from "./components/admin/AdminAnalytics";

export const router = createBrowserRouter([
  {
    path: "/",
    Component: Root,
    children: [
      { index: true, loader: () => redirect("/web") },
      {
        path: "web",
        Component: WebApp,
        children: [
          { index: true, Component: WebHome },
          { path: "browse", Component: WebBrowse },
          { path: "property/:id", Component: WebPropertyDetail },
          { path: "dashboard", Component: WebDashboard },
          { path: "buy-coins", Component: WebBuyCoins },
          { path: "login", Component: WebLogin },
          { path: "register", Component: WebRegister },
          { path: "verify-otp", Component: WebOTPVerify },
          { path: "account", Component: WebAccount },
          { path: "list-property", Component: WebListProperty },
        ],
      },
      { path: "mobile", Component: MobileApp },
      {
        path: "admin",
        Component: AdminApp,
        children: [
          { index: true, Component: AdminOverview },
          { path: "properties", Component: AdminProperties },
          { path: "users", Component: AdminUsers },
          { path: "transactions", Component: AdminTransactions },
          { path: "analytics", Component: AdminAnalytics },
        ],
      },
    ],
  },
]);
