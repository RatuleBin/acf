#!/usr/bin/env python3
"""Serve only the AF Echo Bay UI concept and its bundled preview images."""
from http.server import BaseHTTPRequestHandler, ThreadingHTTPServer
from pathlib import Path
from urllib.parse import unquote, urlsplit
import mimetypes

ROOT = Path(__file__).resolve().parent.parent
PAGE = ROOT / "design" / "af-echo-bay-modern-ui.html"
ASSET_ROOT = ROOT / "assets" / "images"
ALLOWED = {
    "echo-bay-logo.png",
    "af-echo-bay-hero.png",
    "about-northwest-bc.webp",
    "contact-northwest-bc.webp",
    "crane-heavy-lift.webp",
    "electrical-instrumentation.webp",
    "environmental-water-treatment.webp",
    "heavy-civil-quarry.webp",
    "millwright-mechanical.webp",
    "pipeline-transmission.webp",
    "structural-steel-rebar.webp",
    "water-management-dewatering.webp",
}

class Handler(BaseHTTPRequestHandler):
    def do_GET(self):
        path = unquote(urlsplit(self.path).path)
        if path in ("/", "/design/af-echo-bay-modern-ui.html"):
            target = PAGE
        elif path.startswith("/assets/images/") and Path(path).name in ALLOWED:
            target = ASSET_ROOT / Path(path).name
        else:
            self.send_error(404)
            return
        try:
            data = target.read_bytes()
        except OSError:
            self.send_error(404)
            return
        content_type = mimetypes.guess_type(target.name)[0] or "application/octet-stream"
        self.send_response(200)
        self.send_header("Content-Type", content_type)
        self.send_header("Content-Length", str(len(data)))
        self.send_header("Cache-Control", "no-store")
        self.end_headers()
        self.wfile.write(data)

    def log_message(self, fmt, *args):
        print("%s - %s" % (self.address_string(), fmt % args))

if __name__ == "__main__":
    ThreadingHTTPServer(("0.0.0.0", 4173), Handler).serve_forever()
