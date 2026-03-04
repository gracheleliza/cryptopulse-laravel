from selenium import webdriver
from selenium.webdriver.common.by import By
from selenium.webdriver.support.ui import Select, WebDriverWait
from selenium.webdriver.support import expected_conditions as EC
import time

driver = webdriver.Chrome()
driver.maximize_window()

wait = WebDriverWait(driver, 10)

driver.get("http://task-manager.test/crypto")

# Click Fetch
fetch_button = wait.until(
    EC.element_to_be_clickable((By.ID, "fetch-btn"))
)
fetch_button.click()

# Wait until dropdown has options
wait.until(lambda d: len(Select(
    d.find_element(By.NAME, "coin")
).options) > 1)

# Get all coin names first (as plain strings)
dropdown = Select(driver.find_element(By.NAME, "coin"))
coin_names = [opt.text.strip() for opt in dropdown.options if opt.get_attribute("value") != ""]

print("\nRunning Dynamic Coin Tests\n")

for coin_name in coin_names:

    print(f"Testing coin: {coin_name}")

    # Re-find dropdown after page reload
    dropdown = Select(wait.until(
        EC.element_to_be_clickable((By.NAME, "coin"))
    ))

    dropdown.select_by_visible_text(coin_name)

    search_button = driver.find_element(By.ID, "search-btn")
    search_button.click()

    wait.until(
        EC.presence_of_element_located((By.ID, "search-result"))
    )

    page_source = driver.page_source

    if coin_name in page_source:
        print(f" PASS: {coin_name} displayed correctly\n")
    else:
        print(f" FAIL: {coin_name} not found\n")