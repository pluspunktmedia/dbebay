import { defineConfig } from "vite";
import laravel from "laravel-vite-plugin";
import { bunny } from "laravel-vite-plugin/fonts";
import tailwindcss from "@tailwindcss/vite";

export default defineConfig({
    plugins: [
        laravel({
            // app.css importiert header.css, footer.css, flashmessages.css usw.
            input: ["resources/css/app.css", "resources/js/app.js"],
            refresh: true,
            fonts: [
                bunny("Instrument Sans", {
                    weights: [400, 500, 600],
                    optimizedFallbacks: false,
                }),
            ],
        }),
        tailwindcss(),
    ],
    server: process.env.VITE_IN_DOCKER
        ? {
              // Im Docker-Container: von außen erreichbar machen,
              // der Browser lädt die Dateien aber über localhost
              host: "0.0.0.0",
              port: 5173,
              strictPort: true,
              hmr: { host: "localhost" },
              // Dateiänderungen von Windows kommen im Container nur per Polling an
              // Nur resources/ & Co. beobachten: vendor/ (über 9.000 Dateien)
              // per Polling abzufragen blockiert sonst den ganzen Server
              watch: {
                  usePolling: true,
                  interval: 300,
                  ignored: [
                      "**/vendor/**",
                      "**/storage/**",
                      "**/bootstrap/cache/**",
                      "**/public/**",
                      "**/.git/**",
                      "**/vorlage/**",
                  ],
              },
          }
        : {
              watch: {
                  ignored: ["**/storage/framework/views/**"],
              },
          },
});
