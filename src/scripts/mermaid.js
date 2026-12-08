import mermaid from "mermaid";

await document.fonts.ready;
mermaid.initialize({ startOnLoad: false, theme: "default" });
mermaid.run({ querySelector: ".mermaid" });
