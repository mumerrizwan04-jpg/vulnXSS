import requests
from bs4 import BeautifulSoup

url = "https://example.com"
html = requests.get(url).text
soup = BeautifulSoup(html, "html.parser")

scripts = soup.find_all("script")
with open("scraped_payloads.txt", "w") as f:
    for s in scripts:
        f.write(str(s) + "\n")
print("Scraped script tags saved.")
