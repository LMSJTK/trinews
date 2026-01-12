import requests

def fetch_rss_feed(url):
    response = requests.get(url)
    if response.status_code == 200:
        return response.text
    else:
        print(f"Failed to fetch RSS feed from the URL: {url}")
        return None

# Example usage
rss_url = "https://www.timesnews.net/search/?f=rss&t=article&l=50&s=start_time&sd=desc&k%5B%5D=%23topstory"  # Replace with the actual RSS feed URL
xml_content = fetch_rss_feed(rss_url)
if xml_content:
    print(xml_content)
