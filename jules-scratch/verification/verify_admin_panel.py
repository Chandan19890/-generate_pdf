import os
from playwright.sync_api import sync_playwright, expect

def run(playwright):
    browser = playwright.chromium.launch(headless=True)
    page = browser.new_page()

    # 1. Navigate to the login page and take a screenshot
    login_url = "http://localhost:8000/index.php"
    page.goto(login_url)
    expect(page.get_by_role("heading", name="Admin Login")).to_be_visible()
    page.screenshot(path="jules-scratch/verification/01_login_page.png")

    # 2. Fill in the login form and click login
    page.get_by_label("Username").fill("admin")
    page.get_by_label("Password").fill("password")
    page.get_by_role("button", name="Login").click()

    # 3. Wait for navigation to the dashboard and take a screenshot
    expect(page).to_have_url("http://localhost:8000/dashboard.php")
    expect(page.get_by_role("heading", name="Admin Panel")).to_be_visible()
    page.screenshot(path="jules-scratch/verification/02_dashboard.png")

    # 4. Navigate to the products page and take a screenshot
    page.get_by_role("link", name="Products").click()
    expect(page).to_have_url("http://localhost:8000/products.php")
    expect(page.get_by_role("heading", name="Manage Products")).to_be_visible()
    page.screenshot(path="jules-scratch/verification/03_products_page.png")

    # 5. Navigate to the orders page and take a screenshot
    page.get_by_role("link", name="Orders").click()
    expect(page).to_have_url("http://localhost:8000/orders.php")
    expect(page.get_by_role("heading", name="Manage Orders")).to_be_visible()
    page.screenshot(path="jules-scratch/verification/04_orders_page.png")

    # 6. Navigate to the customers page and take a screenshot
    page.get_by_role("link", name="Customers").click()
    expect(page).to_have_url("http://localhost:8000/customers.php")
    expect(page.get_by_role("heading", name="Manage Customers")).to_be_visible()
    page.screenshot(path="jules-scratch/verification/05_customers_page.png")


    browser.close()

with sync_playwright() as playwright:
    run(playwright)
