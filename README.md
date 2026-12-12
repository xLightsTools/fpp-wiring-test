# Wiring Viewer Display Testing (FPP plugin)

Light up a prop, one string of a prop, or a whole port on your controllers straight from the
[xLights Wiring Viewer](https://www.xlightstools.com/wiring/), on your phone or your computer.

In the Wiring Viewer, open a prop and tap **Test**. This page opens on your FPP and lights it up. Then you can:

- pick a color (red, green, blue or white) or an RGB cycle (red, green, blue, a second each); it lights at the brightness set in xLights for that port or prop, or dimmer (half or a quarter of it), never brighter
- light it all, or **one pixel at a time** to find where a string stops
- tap **Stop**, or let it turn itself off after one minute

It uses FPP's own **Test Start** command (the same as **Status/Control → Display Testing**) and only the channels the
Wiring Viewer sends. With **MultiSync** on (the default) your remote FPPs light their part too, so props on other
networks or behind an FPP proxy work from this one FPP. It won't start while a show is playing, and it changes nothing else on your FPP.

## Install

1. In FPP, go to **Content Setup → Plugin Manager**.
2. Paste this into the box at the bottom and click **Retrieve Plugin Info**:

   `https://raw.githubusercontent.com/xLightsTools/fpp-wiring-test/main/pluginInfo.json`
3. Click **Install**.

Install it on the FPP that plays your show (your "Player Only" FPP in xLights). The remotes don't need it. The Wiring Viewer finds that FPP's
address in your xLights setup; you can change it under **Manage → Test lights with FPP**.

## Good to know

- The channel numbers come from xLights. They match FPP when its outputs were set up from xLights with **FPP Connect**.
- Pixels with 4 channels (RGBW) are lit as plain channel ranges, so colors may look shifted on those.
- Questions or problems: [open an issue](https://github.com/xLightsTools/fpp-wiring-test/issues).
