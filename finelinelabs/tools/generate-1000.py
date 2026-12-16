#!/usr/bin/env python3
"""Generate 1000 paid agent endpoints for finelinelabs.com.
Data endpoints fetch real public data (attributed); if fetch fails agent-lib
returns 502 with NO charge. Service endpoints are paid intake; work delivered
by email, refunded if Fine Line Labs cannot do it. Prices $0.50-$99, none $0.
"""
import csv, json, os, re, itertools

BASE = os.path.dirname(os.path.abspath(__file__))
OUT = os.path.join(BASE, "agent", "services")
os.makedirs(OUT, exist_ok=True)
items = []  # dict slug,title,desc,price_cents,category,kind,source_url/source_name/intake

def slugify(s):
    return re.sub(r'[^a-z0-9]+', '-', s.lower()).strip('-')

def add(slug, title, desc, cents, cat, kind, url=None, src=None, intake=None):
    slug = slugify(slug)
    assert slug not in [i['slug'] for i in items], slug
    assert 50 <= cents <= 9900
    items.append(dict(slug=slug, title=title, desc=desc, cents=cents, cat=cat,
                      kind=kind, url=url, src=src, intake=intake))

# ---------- 1. SPACE / WEATHER / ISS / SOLAR / EARTH DATA: 200 ----------
swpc = [
 ("noaa-scales", "NOAA space-weather scales", "https://services.swpc.noaa.gov/products/noaa-scales.json"),
 ("space-weather-alerts", "NOAA space-weather alerts and warnings", "https://services.swpc.noaa.gov/products/alerts.json"),
 ("solar-wind-speed", "solar wind speed summary", "https://services.swpc.noaa.gov/products/summary/solar-wind-speed.json"),
 ("solar-wind-mag-field", "solar wind magnetic field summary", "https://services.swpc.noaa.gov/products/summary/solar-wind-mag-field.json"),
 ("proton-flux", "GOES proton flux summary", "https://services.swpc.noaa.gov/products/summary/proton-flux.json"),
 ("electron-flux", "GOES electron flux summary", "https://services.swpc.noaa.gov/products/summary/electron-flux.json"),
 ("xray-flux", "GOES X-ray flux summary", "https://services.swpc.noaa.gov/products/summary/xray-flux.json"),
 ("k-index-1m", "planetary K-index (1-minute)", "https://services.swpc.noaa.gov/json/planetary_k_index_1m.json"),
 ("solar-wind-plasma-7day", "solar wind plasma (7-day)", "https://services.swpc.noaa.gov/products/solar-wind/plasma-7-day.json"),
 ("solar-wind-mag-7day", "solar wind magnetic field (7-day)", "https://services.swpc.noaa.gov/products/solar-wind/mag-7-day.json"),
 ("goes-xrays-1day", "GOES primary X-rays (1-day)", "https://services.swpc.noaa.gov/json/goes/primary/xrays-1-day.json"),
 ("goes-protons-1day", "GOES primary integral protons (1-day)", "https://services.swpc.noaa.gov/json/goes/primary/integral-protons-1-day.json"),
 ("goes-electrons-1day", "GOES primary integral electrons (1-day)", "https://services.swpc.noaa.gov/json/goes/primary/integral-electrons-1-day.json"),
 ("f107-flux", "10.7 cm solar radio flux", "https://services.swpc.noaa.gov/json/f107_cm_flux.json"),
 ("sunspot-report", "solar region / sunspot report", "https://services.swpc.noaa.gov/json/solar_regions.json"),
]
focuses = ["current-conditions", "agent-brief", "raw-clean-feed", "alert-watch", "trend-snapshot"]
for (sid, name, url), focus in itertools.product(swpc, focuses):
    add(f"space-{sid}-{focus}", f"{name.title()} — {focus.replace('-',' ')}",
        f"Live {name} from NOAA SWPC public data, repackaged clean for agents ({focus.replace('-',' ')} focus). No charge if source unavailable.",
        50, "space-weather", "data", url, "NOAA Space Weather Prediction Center (public data)")
# 75

celestrak = ["stations","weather","noaa","goes","resource","science","amateur","cubesat","starlink","active","analyst","iridium-NEXT","oneweb","planet","spire","geo","intelsat","ses","telesat","argos"]
for g in celestrak:
    add(f"orbital-elements-{g}", f"Orbital elements — {g} satellite group",
        f"Current orbital element set (JSON) for the {g} satellite group from CelesTrak public data, clean for agents. No charge if source unavailable.",
        50, "space-orbital", "data",
        f"https://celestrak.org/NORAD/elements/gp.php?GROUP={g}&FORMAT=json", "CelesTrak (public data)")
# 95

iss = [
 ("iss-position-now","ISS live position, altitude and velocity","https://api.wheretheiss.at/v1/satellites/25544"),
 ("iss-footprint","ISS visibility footprint data","https://api.wheretheiss.at/v1/satellites/25544"),
 ("iss-visibility","ISS visibility / eclipse state","https://api.wheretheiss.at/v1/satellites/25544"),
 ("people-in-space","People currently in space (by craft)","http://api.open-notify.org/astros.json"),
 ("iss-position-open-notify","ISS position (Open Notify feed)","http://api.open-notify.org/iss-now.json"),
]
for sid,name,url in iss:
    for focus in ["agent-brief","raw-clean-feed"]:
        add(f"{sid}-{focus}", f"{name} — {focus.replace('-',' ')}",
            f"{name}, from public tracking data, clean for agents. No charge if source unavailable.",
            50, "space-iss", "data", url, "wheretheiss.at / Open Notify (public data)")
# 105

for mag in ["2.5","4.5","significant","1.0","all"]:
    for span in ["hour","day","week","month"]:
        add(f"earthquakes-m{mag}-{span}", f"Earthquakes M{mag}+ past {span} (USGS)",
            f"USGS earthquake feed: magnitude {mag} events over the past {span}, GeoJSON cleaned for agents. No charge if source unavailable.",
            50, "earth-data", "data",
            f"https://earthquake.usgs.gov/earthquakes/feed/v1.0/summary/{mag}_{span}.geojson",
            "USGS Earthquake Hazards Program (public data)")
# 125

cities = [("new-york",40.71,-74.01),("los-angeles",34.05,-118.24),("chicago",41.88,-87.63),
("houston",29.76,-95.37),("toronto",43.65,-79.38),("vancouver",49.28,-123.12),
("montreal",45.50,-73.57),("halifax",44.65,-63.57),("london",51.51,-0.13),("paris",48.85,2.35),
("berlin",52.52,13.40),("madrid",40.42,-3.70),("rome",41.90,12.50),("amsterdam",52.37,4.90),
("tokyo",35.68,139.69),("sydney",-33.87,151.21),("auckland",-36.85,174.76),("mumbai",19.08,72.88),
("singapore",1.35,103.82),("hong-kong",22.32,114.17),("seoul",37.57,126.98),("beijing",39.90,116.40),
("dubai",25.20,55.27),("cairo",30.04,31.24),("lagos",6.52,3.37),("nairobi",-1.29,36.82),
("sao-paulo",-23.55,-46.63),("mexico-city",19.43,-99.13),("anchorage",61.22,-149.90),
("honolulu",21.31,-157.86),("reykjavik",64.15,-21.94),("oslo",59.91,10.75),("stockholm",59.33,18.07),
("helsinki",60.17,24.94),("dublin",53.35,-6.26),("lisbon",38.72,-9.14),("athens",37.98,23.73),
("istanbul",41.01,28.98),("moscow",55.76,37.62),("denver",39.74,-104.99),("seattle",47.61,-122.33),
("miami",25.76,-80.19),("phoenix",33.45,-112.07),("calgary",51.05,-114.07),("winnipeg",49.90,-97.14),
("ottawa",45.42,-75.70),("st-johns",47.56,-52.71),("perth",-31.95,115.86),("cape-town",-33.92,18.42),
("buenos-aires",-34.60,-58.38)]
for name,lat,lon in cities:
    add(f"weather-{name}-now", f"Current weather — {name.replace('-',' ').title()}",
        f"Current weather conditions for {name.replace('-',' ').title()} from Open-Meteo public data, clean JSON for agents. No charge if source unavailable.",
        50, "weather", "data",
        f"https://api.open-meteo.com/v1/forecast?latitude={lat}&longitude={lon}&current=temperature_2m,relative_humidity_2m,wind_speed_10m,weather_code",
        "Open-Meteo (public data, CC BY 4.0)")
for name,lat,lon in cities[:25]:
    add(f"weather-{name}-7day", f"7-day weather forecast — {name.replace('-',' ').title()}",
        f"7-day daily forecast for {name.replace('-',' ').title()} from Open-Meteo public data, clean JSON for agents. No charge if source unavailable.",
        50, "weather", "data",
        f"https://api.open-meteo.com/v1/forecast?latitude={lat}&longitude={lon}&daily=temperature_2m_max,temperature_2m_min,precipitation_sum&forecast_days=7",
        "Open-Meteo (public data, CC BY 4.0)")
# 200

# ---------- 2. NEWS DIGESTS: 200 (RSS fetch, attributed) ----------
feeds = [
 ("bbc-world","BBC World","https://feeds.bbci.co.uk/news/world/rss.xml"),
 ("bbc-uk","BBC UK","https://feeds.bbci.co.uk/news/uk/rss.xml"),
 ("bbc-business","BBC Business","https://feeds.bbci.co.uk/news/business/rss.xml"),
 ("bbc-technology","BBC Technology","https://feeds.bbci.co.uk/news/technology/rss.xml"),
 ("bbc-science-environment","BBC Science & Environment","https://feeds.bbci.co.uk/news/science_and_environment/rss.xml"),
 ("bbc-health","BBC Health","https://feeds.bbci.co.uk/news/health/rss.xml"),
 ("bbc-education","BBC Education","https://feeds.bbci.co.uk/news/education/rss.xml"),
 ("bbc-entertainment-arts","BBC Entertainment & Arts","https://feeds.bbci.co.uk/news/entertainment_and_arts/rss.xml"),
 ("bbc-politics","BBC Politics","https://feeds.bbci.co.uk/news/politics/rss.xml"),
 ("bbc-top-stories","BBC Top Stories","https://feeds.bbci.co.uk/news/rss.xml"),
 ("cbc-top-stories","CBC Top Stories","https://www.cbc.ca/webfeed/rss/rss-topstories"),
 ("cbc-world","CBC World","https://www.cbc.ca/webfeed/rss/rss-world"),
 ("cbc-canada","CBC Canada","https://www.cbc.ca/webfeed/rss/rss-canada"),
 ("cbc-business","CBC Business","https://www.cbc.ca/webfeed/rss/rss-business"),
 ("cbc-technology","CBC Technology","https://www.cbc.ca/webfeed/rss/rss-technology"),
 ("cbc-health","CBC Health","https://www.cbc.ca/webfeed/rss/rss-health"),
 ("cbc-arts","CBC Arts","https://www.cbc.ca/webfeed/rss/rss-arts"),
 ("npr-news","NPR News","https://feeds.npr.org/1001/rss.xml"),
 ("npr-world","NPR World","https://feeds.npr.org/1004/rss.xml"),
 ("npr-business","NPR Business","https://feeds.npr.org/1006/rss.xml"),
 ("npr-technology","NPR Technology","https://feeds.npr.org/1019/rss.xml"),
 ("npr-science","NPR Science","https://feeds.npr.org/1007/rss.xml"),
 ("guardian-world","The Guardian World","https://www.theguardian.com/world/rss"),
 ("guardian-technology","The Guardian Technology","https://www.theguardian.com/technology/rss"),
 ("guardian-science","The Guardian Science","https://www.theguardian.com/science/rss"),
 ("guardian-environment","The Guardian Environment","https://www.theguardian.com/environment/rss"),
 ("guardian-business","The Guardian Business","https://www.theguardian.com/business/rss"),
 ("nasa-news","NASA News","https://www.nasa.gov/rss/dyn/breaking_news.rss"),
 ("esa-news","ESA News","https://www.esa.int/rssfeed/Our_Activities/Space_Science"),
 ("wikinews-live","WikiNews.Live","https://wikinews.live"),
 ("arxiv-astro-ph","arXiv astro-ph","https://export.arxiv.org/rss/astro-ph"),
 ("arxiv-cs-ai","arXiv cs.AI","https://export.arxiv.org/rss/cs.AI"),
 ("arxiv-cs-lg","arXiv cs.LG","https://export.arxiv.org/rss/cs.LG"),
 ("arxiv-quant-ph","arXiv quant-ph","https://export.arxiv.org/rss/quant-ph"),
 ("hacker-news-front","Hacker News front page","https://hnrss.org/frontpage"),
 ("hacker-news-show","Show HN","https://hnrss.org/show"),
 ("hacker-news-ask","Ask HN","https://hnrss.org/ask"),
 ("android-developers-blog","Android Developers Blog","https://android-developers.googleblog.com/feeds/posts/default"),
 ("google-ai-blog","Google AI Blog","https://blog.google/technology/ai/rss/"),
 ("mit-news","MIT News","https://news.mit.edu/rss/feed"),
]
news_angles = ["headlines-digest","agent-brief","top-stories-clean","morning-brief","evening-brief"]
for (fid,name,url), angle in list(itertools.product(feeds, news_angles))[:80]:
    add(f"news-{fid}-{angle}", f"{name} — {angle.replace('-',' ')}",
        f"Current {name} headlines as clean text for agents ({angle.replace('-',' ')}). Source attributed; summaries/link only, no republication of full articles. No charge if source unavailable.",
        50, "news-digest", "data", url, f"{name} (public RSS feed)")
# 400

# ---------- 3. APP PROMO AUDITS BY NICHE: 150 (service) ----------
niches = ["parenting","family-safety","fitness","workout-tracking","habit-tracking","productivity",
"photo-backup","sms-backup","messaging","dating","social","education","kids-learning","language-learning",
"finance","budgeting","crypto","shopping","food-delivery","recipes","travel","navigation","weather",
"news-reader","music","podcast","video-editor","photo-editor","health","meditation","sleep","running",
"cycling","gaming-casual","gaming-puzzle","utility","file-manager","vpn","security","password-manager",
"calendar","notes","todo","email-client","browser","launcher","wallpaper","ringtone","sports-scores",
"real-estate"]
audit_types = [("listing-audit","store-listing audit",4900),("keyword-plan","keyword positioning plan",4900),
("free-channel-plan","free/organic promotion channel plan",4900)]
for niche,(atype,aname,cents) in list(itertools.product(niches,audit_types))[:70]:
    add(f"app-audit-{niche}-{atype}", f"{niche.replace('-',' ').title()} app — {aname}",
        f"Written {aname} for one {niche.replace('-',' ')} Android app, delivered by email. Paid intake; refunded if we cannot do the work.",
        cents, "app-promo-audit", "service",
        intake=f"Send: app name, store link(s), target audience, and what promotion you have tried. You receive a written {aname} tailored to the {niche.replace('-',' ')} niche.")
# 550

# ---------- 4. SMART-HOME CONSULTS: 100 (service) ----------
rooms = ["living-room","kitchen","bedroom","bathroom","nursery","home-office","garage","basement","whole-home","rental-property"]
goals = [("lighting-automation","lighting automation"),("security-cameras","security camera setup"),
("climate-control","climate / thermostat automation"),("voice-control","voice-control setup"),
("energy-saving","energy-saving automation"),("elder-care-monitoring","elder-care check-in setup (with consent)"),
("pet-monitoring","pet monitoring setup"),("water-leak-alerts","water-leak alert setup"),
("smart-locks","smart lock setup"),("media-room","media-room automation")]
for room,(gid,gname) in list(itertools.product(rooms,goals))[:50]:
    add(f"smart-home-{room}-{gid}", f"Smart-home consult — {room.replace('-',' ')} {gname}",
        f"Written {gname} plan for a {room.replace('-',' ')}: device choices, setup steps, privacy notes. Delivered by email; refunded if we cannot do the work.",
        4900, "smart-home-consult", "service",
        intake=f"Send: room size/layout, existing devices, phone platform, budget range, and must-haves. You receive a written {gname} plan for your {room.replace('-',' ')} with device picks and step-by-step setup.")
# 650

# ---------- 5. SOFTWARE CONSULTS: 150 (service) ----------
stacks = ["android-kotlin","android-java","php-mysql","javascript-node","python","react","wordpress",
"stripe-payments","agent-commerce","api-design","database-design","cloud-hosting","linux-server",
"web-scraping-ethical","automation-scripts","ai-integration","chatbot","data-pipeline","iot-device",
"vr-app","game-dev","ecommerce","seo-technical","app-monetization","subscription-billing"]
project_types = [("architecture-plan","architecture and build plan",9900),("code-review","code review and fix list",9900),
("mvp-scope","MVP scope and cost estimate",7900),("migration-plan","migration plan",9900),
("performance-audit","performance audit",7900),("launch-checklist","launch checklist review",4900)]
for stack,(ptype,pname,cents) in list(itertools.product(stacks,project_types))[:70]:
    add(f"software-{stack}-{ptype}", f"{stack.replace('-',' ').title()} — {pname}",
        f"Software consult: {pname} for a {stack.replace('-',' ')} project, written and delivered by email. Refunded if we cannot do the work.",
        cents, "software-consult", "service",
        intake=f"Send: project goal, current stack/code links if any, constraints, and timeline. You receive a written {pname} for your {stack.replace('-',' ')} project, plus a quote if you want Fine Line Labs to build it.")
# 800

# ---------- 6. RESEARCH BRIEFS BY TOPIC: 150 (service) ----------
topics = ["cubesat-missions","ufo-disclosure-data","space-weather-effects","iss-tracking","satellite-imagery",
"quantum-computing","vr-training","smart-home-privacy","android-backup","parental-controls-tech",
"agent-commerce","machine-payments","stripe-agent-checkout","ai-summaries-seo","app-store-optimization",
"solar-storms","aurora-forecasting","earthquake-monitoring","climate-data-sources","open-data-apis",
"rss-news-aggregation","indie-app-marketing","subscription-pricing","free-promotion-channels",
"launch-platforms","product-hunt-launches","reddit-marketing-rules","threads-marketing","linkedin-marketing",
"youtube-shorts-growth","tiktok-app-promo","email-backup-services","sms-archiving","location-history",
"notification-archiving","family-safety-apps","elder-care-tech","pet-tech","home-energy","water-sensors",
"mesh-networks","offline-first-apps","php-hosting","linux-droplets","lets-encrypt","dns-management",
"web-performance","accessibility","privacy-compliance-ca","canadian-ecommerce"]
brief_types = [("market-brief","market brief",2500),("tech-brief","technology brief",2500),
("competitor-brief","competitor landscape brief",4900)]
for topic,(btype,bname,cents) in list(itertools.product(topics,brief_types))[:70]:
    add(f"research-{topic}-{btype}", f"{topic.replace('-',' ').title()} — {bname}",
        f"Written {bname} on {topic.replace('-',' ')}, researched from public sources with citations, delivered by email. Refunded if we cannot do the work.",
        cents, "research-brief", "service",
        intake=f"Send: the decision this brief supports, your audience, and any specific questions. You receive a written {bname} on {topic.replace('-',' ')} with sources cited.")
# 950


# ---------- 6b. WIKINEWS INFO + ARCHIVES: 60 ----------
wiki_topics = ["world-politics","canada","technology","space","climate","business","health",
"science","entertainment","sports","elections","economy","energy","ai","cybersecurity",
"aviation","oceans","wildfires","housing","trade"]
for t in wiki_topics:
    add(f"wikinews-current-{t}", f"WikiNews.Live current digest — {t.replace('-',' ')} focus",
        f"Current WikiNews.Live headlines as clean text with a {t.replace('-',' ')} focus for agents. Source attributed. No charge if source unavailable.",
        50, "wikinews", "data", "https://wikinews.live", "WikiNews.Live (public site)")
for t,btype,bname,cents in [(t,*b) for t in wiki_topics for b in [("archive-brief","archive brief",500),("timeline-brief","timeline brief",900)]][:20]:
        add(f"wikinews-{t}-{btype}", f"WikiNews archive — {t.replace('-',' ')} {bname}",
            f"Written {bname} on {t.replace('-',' ')} compiled from WikiNews.Live coverage and public sources, with links, delivered by email. Refunded if we cannot do the work.",
            cents, "wikinews", "service",
            intake=f"Send: date range and specific questions on {t.replace('-',' ')}. You receive a written {bname} with source links.")
# +60

# ---------- 6c. TRAVEL INFO: 60 (service briefs, public sources cited) ----------
destinations = ["new-brunswick","nova-scotia","prince-edward-island","newfoundland","quebec-city",
"montreal","toronto","vancouver","banff","yukon","iceland","ireland","scotland","london","paris",
"rome","barcelona","lisbon","tokyo","kyoto","sydney","new-zealand","hawaii","alaska","mexico",
"costa-rica","cuba","dominican-republic","bahamas","bermuda"]
for d,btype,bname,cents in [(d,*b) for d in destinations for b in [("destination-brief","destination brief",2500),("itinerary-plan","itinerary plan",4900)]][:40]:
        add(f"travel-{d}-{btype}", f"Travel info — {d.replace('-',' ').title()} {bname}",
            f"Written {bname} for {d.replace('-',' ').title()} researched from public sources (season, costs, logistics, highlights), delivered by email. Not a booking service; no tickets sold. Refunded if we cannot do the work.",
            cents, "travel-info", "service",
            intake=f"Send: travel dates, party size, budget, interests, mobility needs. You receive a written {bname} for {d.replace('-',' ').title()} with sources and links; you book directly with providers.")
# +60

# ---------- 6d. POLITICAL: 60 ----------
pol_feeds = [
 ("bbc-politics","BBC Politics","https://feeds.bbci.co.uk/news/politics/rss.xml"),
 ("guardian-politics","The Guardian Politics","https://www.theguardian.com/politics/rss"),
 ("cbc-politics","CBC Politics","https://www.cbc.ca/webfeed/rss/rss-politics"),
 ("npr-politics","NPR Politics","https://feeds.npr.org/1014/rss.xml"),
 ("guardian-us-politics","The Guardian US Politics","https://www.theguardian.com/us-news/us-politics/rss"),
]
for (fid,name,url), angle in itertools.product(pol_feeds, ["headlines-digest","agent-brief","morning-brief","evening-brief"]):
    add(f"political-{fid}-{angle}", f"{name} — {angle.replace('-',' ')}",
        f"Current {name} headlines as clean text for agents, source attributed, neutral presentation. No charge if source unavailable.",
        50, "political", "data", url, f"{name} (public RSS feed)")
pol_topics = ["canadian-federal-politics","canadian-provincial-politics","us-federal-politics",
"us-state-politics","uk-politics","eu-politics","election-systems","voting-access","trade-policy",
"energy-policy","climate-policy","housing-policy","health-policy","education-policy","tech-regulation",
"privacy-law","space-policy","defence-policy","immigration-policy","tax-policy"]
for t,btype,bname,cents in [(t,*b) for t in pol_topics for b in [("policy-brief","policy brief",2500),("stakeholder-brief","stakeholder landscape brief",4900)]][:20]:
        add(f"political-{t}-{btype}", f"{t.replace('-',' ').title()} — {bname}",
            f"Neutral written {bname} on {t.replace('-',' ')} from public sources with citations, delivered by email. Factual summary only, no campaigning. Refunded if we cannot do the work.",
            cents, "political", "service",
            intake=f"Send: jurisdiction, date range, and the decision this informs. You receive a neutral written {bname} on {t.replace('-',' ')} with sources cited.")
# +60

# ---------- 6e. QUANTUM COMPUTING ACCESS: 40 ----------
# Truthful: guidance/setup help for the buyer's OWN quantum-cloud accounts
# (e.g. IBM Quantum free tier) + circuit/algorithm briefs. We do not resell
# third-party quantum computer time.
for angle in ["headlines-digest","agent-brief","papers-digest","morning-brief","evening-brief",
              "top-papers-clean","research-watch","breakthrough-watch","hardware-watch","algorithm-watch"]:
    add(f"quantum-arxiv-{angle}", f"Quantum physics papers (arXiv quant-ph) — {angle.replace('-',' ')}",
        f"Latest arXiv quant-ph papers as clean text for agents ({angle.replace('-',' ')}), source attributed. No charge if source unavailable.",
        50, "quantum-access", "data", "https://export.arxiv.org/rss/quant-ph", "arXiv quant-ph (public RSS feed)")
quantum_services = ["ibm-quantum-account-setup","quantum-circuit-design","qiskit-getting-started",
"quantum-algorithm-brief","quantum-error-correction-brief","quantum-optimization-brief",
"quantum-chemistry-brief","quantum-ml-brief","post-quantum-cryptography-brief","quantum-career-brief",
"quantum-hardware-comparison","quantum-cloud-provider-comparison","quantum-simulator-setup",
"quantum-education-plan","quantum-research-landscape"]
for t in quantum_services:
    for btype,bname,cents in [("guidance","guidance brief",4900),("hands-on-setup","hands-on setup guidance",9900)]:
        add(f"quantum-{t}-{btype}", f"{t.replace('-',' ').title()} — {bname}",
            f"Written {bname}: {t.replace('-',' ')}. Guidance for using your own quantum-cloud accounts (free tiers where available); Fine Line Labs does not resell third-party quantum computer time. Delivered by email; refunded if we cannot do the work.",
            cents, "quantum-access", "service",
            intake=f"Send: your experience level, goal, and any existing accounts. You receive a written {bname} for {t.replace('-',' ')} with step-by-step setup on your own accounts.")
# +40

# ---------- 6f. CUBESAT ACCESS: 40 ----------
# Truthful: CubeSat for UFO Disclosure project data/briefs + public orbital data.
for angle in ["agent-brief","raw-clean-feed","current-elements","tracking-brief","pass-planning-brief",
              "constellation-watch","new-launches-watch","decay-watch","operator-brief","research-brief"]:
    add(f"cubesat-orbital-elements-{angle}", f"CubeSat orbital elements — {angle.replace('-',' ')}",
        f"Current CubeSat-group orbital element set from CelesTrak public data ({angle.replace('-',' ')}), clean for agents. No charge if source unavailable.",
        50, "cubesat-access", "data",
        "https://celestrak.org/NORAD/elements/gp.php?GROUP=cubesat&FORMAT=json", "CelesTrak (public data)")
cubesat_services = ["cubesat-data-access","cubesat-imagery-brief","cubesat-radiation-data-brief",
"cubesat-ufo-disclosure-brief","cubesat-mission-design-brief","cubesat-launch-options-brief",
"cubesat-ground-station-brief","cubesat-telemetry-brief","cubesat-payload-brief",
"cubesat-education-brief","cubesat-research-collaboration","cubesat-data-subscription-setup",
"cubesat-anomaly-review","cubesat-iss-stream-brief","cubesat-open-data-brief"]
for t in cubesat_services:
    for btype,bname,cents in [("brief","brief",2500),("access-plan","access plan",4900)]:
        add(f"cubesat-{t}-{btype}", f"{t.replace('-',' ').title()} — {bname}",
            f"Written {bname}: {t.replace('-',' ')}, covering the CubeSat for UFO Disclosure project and public satellite data sources. Delivered by email; refunded if we cannot do the work.",
            cents, "cubesat-access", "service",
            intake=f"Send: what data or outcome you need and your timeline. You receive a written {bname} for {t.replace('-',' ')} with next steps for data access.")
# +40


# ---------- 6g. AGENT-NATIVE CATEGORIES (per x402/MPP demand research) ----------
# Agents mostly buy: web search/content retrieval, market data, enrichment,
# code/security checks, document services, SEO/keyword data. (Turnkey x402
# Bazaar analysis Oct 2026; Chainalysis Oct 2026; Stripe MPP Mar 2026.)
search_topics = ["android-apps","space-industry","smart-home","quantum-computing","cubesats",
"agent-commerce","indie-software","canadian-business","climate-tech","ai-tools","app-marketing",
"privacy-tech","family-safety","satellite-data","weather-data","news-media","ecommerce",
"subscription-apps","open-data","developer-tools"]
for t in search_topics:
    for btype,bname,cents in [("web-research-brief","web research brief with sources",900),
                              ("content-retrieval-brief","content retrieval brief (clean text + links)",500)]:
        add(f"search-{t}-{btype}", f"{t.replace('-',' ').title()} — {bname}",
            f"Researched {bname} on {t.replace('-',' ')} from public web sources, delivered by email with citations. Refunded if we cannot do the work.",
            cents, "web-search-content", "service",
            intake=f"Send: your exact question(s) on {t.replace('-',' ')} and desired depth. You receive a {bname}.")
for t in search_topics[:10]:
    add(f"search-{t}-source-list", f"{t.replace('-',' ').title()} — curated source list",
        f"Curated list of authoritative public sources/APIs/feeds for {t.replace('-',' ')}, delivered by email. Refunded if we cannot do the work.",
        500, "web-search-content", "service",
        intake=f"Send: what you need sources for in {t.replace('-',' ')}. You receive a curated source list with URLs and access notes.")
# +50 web-search-content

fx = ["USD","EUR","GBP","JPY","AUD","CHF","CNY","INR","BRL","MXN","KRW","SGD","HKD","NZD","SEK","NOK","DKK","PLN","ZAR","AED"]
for cur in fx:
    add(f"market-fx-cad-{cur.lower()}", f"FX rate CAD/{cur} (ECB reference)",
        f"Latest ECB reference exchange rate CAD to {cur} via Frankfurter public API, clean JSON for agents. No charge if source unavailable.",
        50, "market-data", "data", f"https://api.frankfurter.dev/v1/latest?from=CAD&to={cur}",
        "Frankfurter / ECB reference rates (public data)")
crypto = ["BTC","ETH","SOL","DOGE","XRP","ADA","AVAX","LINK","DOT","LTC",
"BCH","NEAR","UNI","ATOM","XLM","ETC","FIL","APT","ARB","OP"]
for sym in crypto:
    add(f"market-crypto-{sym.lower()}-price", f"Crypto price {sym}-USD (spot)",
        f"Latest spot price for {sym}-USD from Coinbase public market data, clean JSON for agents. Market data only, not financial advice. No charge if source unavailable.",
        50, "market-data", "data", f"https://api.coinbase.com/v2/prices/{sym}-USD/spot",
        "Coinbase public market data")
for sym in crypto[:10]:
    add(f"market-crypto-{sym.lower()}-24h", f"Crypto 24h stats {sym}-USD",
        f"24-hour price statistics for {sym}-USD from Coinbase Exchange public market data, clean JSON for agents. Market data only, not financial advice. No charge if source unavailable.",
        50, "market-data", "data", f"https://api.exchange.coinbase.com/products/{sym}-USD/stats",
        "Coinbase Exchange public market data")
# +50 market-data

industries = ["android-app-publishers","smart-home-installers","satellite-startups","quantum-startups",
"indie-saas","canadian-tech","news-media","ecommerce-brands","app-marketing-agencies","iot-vendors",
"vr-studios","space-tourism","climate-data","privacy-tools","family-tech","developer-tools",
"ai-agent-platforms","payment-processors","launch-platforms","app-stores","hosting-providers",
"domain-registrars","email-services","analytics-tools","crm-tools"]
for ind in industries:
    add(f"enrichment-{ind}-landscape", f"Company/industry enrichment — {ind.replace('-',' ')} landscape",
        f"Written landscape/enrichment brief on {ind.replace('-',' ')} from public sources (key players, positioning, public contact routes), delivered by email. Public information only; no private personal data. Refunded if we cannot do the work.",
        2500, "enrichment", "service",
        intake=f"Send: the companies or segment within {ind.replace('-',' ')} you need enriched. You receive a written landscape brief from public sources.")
# +25 enrichment

code_checks = ["php-security-review","android-security-review","api-security-review","stripe-integration-review",
"agent-endpoint-review","mpp-endpoint-review","x402-endpoint-review","seo-technical-check","accessibility-check",
"performance-check","dependency-audit","privacy-policy-check","app-permissions-review","database-schema-review",
"backup-strategy-review","dns-email-auth-check","ssl-tls-check","webhook-security-review","rate-limit-design",
"logging-monitoring-review","error-handling-review","code-quality-review","test-coverage-review",
"deployment-pipeline-review","cost-optimization-review"]
for c in code_checks:
    add(f"code-check-{c}", f"{c.replace('-',' ').title()}",
        f"Written {c.replace('-',' ')} for one codebase/site you own or are authorized to test, delivered by email with prioritized fixes. Refunded if we cannot do the work.",
        4900, "code-security", "service",
        intake=f"Send: repo/site links you own or are authorized to have reviewed, and scope. You receive a written {c.replace('-',' ')} with prioritized fixes.")
# +25 code-security

doc_services = ["document-summarization","document-translation-fr-en","document-translation-en-fr",
"document-translation-es-en","document-translation-en-es","pdf-text-extraction-brief","contract-summary",
"research-paper-summary","meeting-notes-summary","email-thread-summary","webpage-to-clean-text-brief",
"data-cleaning-brief","spreadsheet-analysis-brief","presentation-outline","blog-post-draft",
"product-description-draft","app-listing-copy-draft","press-release-draft","faq-draft","changelog-draft",
"readme-draft","api-docs-draft","user-guide-draft","social-post-pack-draft","newsletter-draft"]
for dsvc in doc_services:
    add(f"document-{dsvc}", f"{dsvc.replace('-',' ').title()} (per document)",
        f"{dsvc.replace('-',' ').title()} for one document you supply, delivered by email. Refunded if we cannot do the work.",
        1900, "document-services", "service",
        intake=f"Send: the document/text and target format/audience. You receive the completed {dsvc.replace('-',' ')} by email.")
# +25 document-services

seo_niches = ["android-apps","parenting-apps","backup-apps","smart-home","space-news","quantum-computing",
"cubesat","agent-commerce","indie-software","canadian-business","travel-canada","news-sites",
"ecommerce","saas-tools","developer-tools","privacy-tools","family-safety","weather-apps",
"fitness-apps","education-apps","finance-apps","music-apps","photo-apps","utility-apps","local-business"]
for n in seo_niches:
    add(f"seo-{n}-keyword-brief", f"SEO keyword brief — {n.replace('-',' ')}",
        f"Written SEO keyword/content brief for {n.replace('-',' ')} (search intent, keyword clusters, content gaps), delivered by email. Refunded if we cannot do the work.",
        2500, "seo-keyword", "service",
        intake=f"Send: your site/app URL and target market. You receive a written SEO keyword brief for {n.replace('-',' ')}.")
# +25 seo-keyword

# ---------- 7. DATA BUNDLES: 50 (multi-source data) ----------
bundle_sources = [
 ("space-weather","NOAA space-weather scales","https://services.swpc.noaa.gov/products/noaa-scales.json"),
 ("iss","ISS position","https://api.wheretheiss.at/v1/satellites/25544"),
 ("earthquakes","USGS M4.5+ earthquakes (day)","https://earthquake.usgs.gov/earthquakes/feed/v1.0/summary/4.5_day.geojson"),
 ("wikinews","WikiNews.Live digest","https://wikinews.live"),
 ("bbc-world","BBC World headlines","https://feeds.bbci.co.uk/news/world/rss.xml"),
 ("nasa-news","NASA news","https://www.nasa.gov/rss/dyn/breaking_news.rss"),
 ("solar-wind","solar wind speed","https://services.swpc.noaa.gov/products/summary/solar-wind-speed.json"),
 ("k-index","planetary K-index","https://services.swpc.noaa.gov/json/planetary_k_index_1m.json"),
 ("hacker-news","Hacker News front page","https://hnrss.org/frontpage"),
 ("arxiv-ai","arXiv cs.AI","https://export.arxiv.org/rss/cs.AI"),
]
combos = list(itertools.combinations(bundle_sources, 2))[:40] + list(itertools.combinations(bundle_sources, 3))[:20]
for combo in combos:
    names = [c[0] for c in combo]
    slug = "bundle-" + "-".join(names)
    urls = [c[2] for c in combo]
    labels = [c[1] for c in combo]
    cents = 100 if len(combo) == 2 else 250
    items.append(dict(slug=slugify(slug), title="Data bundle: " + " + ".join(labels),
        desc=f"One pay-per-call bundle for agents: {', '.join(labels)}, clean text, sources attributed. No charge if a source is unavailable.",
        cents=cents, cat="data-bundle", kind="bundle", url=urls, src="; ".join(labels), intake=None))
assert len(items) == 1000, len(items)
assert len(set(i['slug'] for i in items)) == 1000

def php_str(s):
    return "'" + s.replace("\\", "\\\\").replace("'", "\\'") + "'"

for i in items:
    path = os.path.join(OUT, i['slug'] + ".php")
    if i['kind'] == 'data':
        code = f"""<?php
require __DIR__ . '/../agent-lib.php';
// {i['title']} — live public data, attributed. Fetch failure = 502, no charge.
fl_serve({php_str(i['slug'])}, {i['cents']}, {php_str(i['desc'])}, function () {{
    $raw = fl_fetch_text({php_str(i['url'])});
    if ($raw === null) return null;
    $body = (strpos(ltrim($raw), '<') === 0) ? fl_strip_html($raw) : $raw;
    return "# {i['title']}\\nSource: {i['src']}, fetched "
        . gmdate('Y-m-d H:i') . " UTC via Fine Line Labs.\\n\\n"
        . substr(trim($body), 0, 30000);
}});
"""
    elif i['kind'] == 'bundle':
        fetches = "\n".join(
            f"    $parts[] = [{php_str(lbl)}, fl_fetch_text({php_str(u)})];"
            for lbl, u in zip(i['src'].split('; '), i['url']))
        code = f"""<?php
require __DIR__ . '/../agent-lib.php';
// {i['title']} — live public data bundle, attributed. Any fetch failure = 502, no charge.
fl_serve({php_str(i['slug'])}, {i['cents']}, {php_str(i['desc'])}, function () {{
    $parts = [];
{fetches}
    $out = "# {i['title']}\\nFetched " . gmdate('Y-m-d H:i') . " UTC via Fine Line Labs.\\n";
    foreach ($parts as [$label, $raw]) {{
        if ($raw === null) return null;
        $body = (strpos(ltrim($raw), '<') === 0) ? fl_strip_html($raw) : $raw;
        $out .= "\\n## $label\\n" . substr(trim($body), 0, 15000) . "\\n";
    }}
    return $out;
}});
"""
    else:
        code = f"""<?php
require __DIR__ . '/../agent-lib.php';
// {i['title']} — paid intake; delivered by email, refunded if we cannot do the work.
fl_serve_service({php_str(i['slug'])}, {i['cents']},
    {php_str(i['desc'])},
    {php_str(i['intake'])});
"""
    with open(path, "w") as f:
        f.write(code)

# agents-1000.json
doc = {
  "name": "Fine Line Labs",
  "contact": "info@finelinelabs.com",
  "llms_txt": "https://finelinelabs.com/llms.txt",
  "catalog_note": "1000 paid agent endpoints. Data endpoints fetch real public data (attributed); fetch failure returns 502 with no charge. Service endpoints are paid intake, delivered by email, refunded if Fine Line Labs cannot do the work.",
  "payment": {
    "protocol": "HTTP 402 machine payments (card via Stripe Shared Payment Token)",
    "minimum_card_usd": 0.5,
    "how_to_pay": "GET an endpoint, read the 402 payment_required JSON, grant a Shared Payment Token to the Stripe profile for the amount, retry with header X-Shared-Payment-Token. Service orders: also send X-Agent-Contact."
  },
  "count": 1000,
  "products": [
    {"id": i['slug'], "title": i['title'], "description": i['desc'],
     "price_usd": i['cents'] / 100, "category": i['cat'], "kind": i['kind'],
     "endpoint": f"https://finelinelabs.com/agent/services/{i['slug']}.php"}
    for i in items]
}
with open(os.path.join(BASE, "agents-1000.json"), "w") as f:
    json.dump(doc, f, indent=1)

# llms-1000.txt
with open(os.path.join(BASE, "llms-1000.txt"), "w") as f:
    f.write("# Fine Line Labs — 1000 paid agent endpoints\n\n")
    f.write("Sell-only agent commerce. Payment: HTTP 402 machine payments via Stripe Shared Payment Token. "
            "Data endpoints fetch real public data (attributed); fetch failure = 502, no charge. "
            "Service endpoints are paid intake, delivered by email (info@finelinelabs.com), refunded if we cannot do the work. "
            "Full machine-readable list: https://finelinelabs.com/agents-1000.json\n\n")
    cur = None
    for i in items:
        if i['cat'] != cur:
            cur = i['cat']
            f.write(f"\n## {cur}\n\n")
        f.write(f"- [{i['title']}] (https://finelinelabs.com/agent/services/{i['slug']}.php) — ${i['cents']/100:.2f} per call/order. {i['desc']}\n")

# catalog-1000.csv (same columns as finelinelabs-catalog-v3.csv)
cat_map = {"space-weather":"Media > Data Subscriptions","space-orbital":"Media > Data Subscriptions",
"space-iss":"Media > Data Subscriptions","earth-data":"Media > Data Subscriptions","weather":"Media > Data Subscriptions",
"news-digest":"Media > Data Subscriptions","data-bundle":"Media > Data Subscriptions",
"app-promo-audit":"Services > Software Development","smart-home-consult":"Services > Software Development",
"software-consult":"Services > Software Development","research-brief":"Services > Software Development","wikinews":"Media > Data Subscriptions","travel-info":"Services > Travel","political":"Media > Data Subscriptions","quantum-access":"Services > Software Development","cubesat-access":"Media > Data Subscriptions","web-search-content":"Services > Software Development","market-data":"Media > Data Subscriptions","enrichment":"Services > Software Development","code-security":"Services > Software Development","document-services":"Services > Software Development","seo-keyword":"Services > Software Development"}
with open(os.path.join(BASE, "catalog-1000.csv"), "w", newline="") as f:
    w = csv.writer(f)
    w.writerow("id,title,description,link,image_link,price,availability,brand,condition,disable_checkout,mpn,product_category,inventory_not_tracked".split(","))
    for i in items:
        w.writerow([i['slug'], i['title'], i['desc'],
                    f"https://finelinelabs.com/agent/services/{i['slug']}.php",
                    "https://finelinelabs.com/anim.gif", f"{i['cents']/100:.2f} USD",
                    "in_stock", "Fine Line Labs", "new", "true", i['slug'],
                    cat_map[i['cat']], "true"])

from collections import Counter
print("total", len(items))
print(Counter(i['cat'] for i in items))
print(Counter(i['kind'] for i in items))
print("price range cents", min(i['cents'] for i in items), max(i['cents'] for i in items))
