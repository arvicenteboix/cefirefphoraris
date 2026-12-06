                        var response = arguments[0].response;
                        var path = "";
                        if (typeof response === "string") {
                            path = response.trim();
                        } else if (typeof response === "object" && response !== null) {
                            path = response.path || response.file || String(response);
                        } else {
                            path = String(response || "");
                        }
                        path = path.replace(/\\\\/g, "/").replace(/\/\/+/g, "/");
                        self.arxiu_pujat = path;
