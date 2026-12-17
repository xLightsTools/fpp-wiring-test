# Wiring Viewer Display Testing (FPP plugin)

Light up a prop, one string of a prop, or a whole port on your controllers straight from the
[xLights Wiring Viewer](https://www.xlightstools.com/wiring/), on your phone or your computer.

## How to use it

In the Wiring Viewer, click or tap a prop. Its details show a **Test on FPP** row with:

- **This prop**: lights the whole prop. For one string of a multi-string prop, it says **This string** and lights only that string.
- **Whole port**: lights every prop on that port.

The test page opens on your FPP and lights it right away. Then you can:

- **Color**: red, green, blue, white, or an RGB cycle (red, green, blue, one second each).
- **Brightness**: each button shows the real brightness the pixels light at. **Your setting** is the brightness set in xLights for that port or prop (for example 30%). **Half of it** and **A quarter** go dimmer (15% and 7.5% in that example). It never goes brighter than your xLights setting, because the controller applies that setting itself.
- **Light**:
  - **All of it**: every pixel of the prop, string or port.
  - **One pixel at a time**: one pixel lit; step with ◀ ▶ or jump ±10 to find where a string stops or a pixel is bad.
  - **Trail**: pixels 1 up to the one shown stay lit, so testing pixel 24 lights 24 pixels. Step forward to grow it and back to shrink it.
- **Use MultiSync for FPP remote if needed**: on by default, so props on remote FPPs or behind an FPP proxy light too.
- **Stop**: turns test mode off right away and keeps the page open. Stop turns off any test on this FPP, even one started elsewhere.

Each test turns itself off after one minute. When the Wiring Viewer opened the page, it also closes the page and takes you back. Leaving the page turns the test off too.

## Install

1. In FPP, go to **Content Setup → Plugin Manager**.
2. Paste this into the box at the bottom and click **Retrieve Plugin Info**:

   `https://raw.githubusercontent.com/xLightsTools/fpp-wiring-test/main/pluginInfo.json`
3. Click **Install**.

Install it on the FPP that plays your show (your "Player Only" FPP in xLights). The remotes don't need it. The Wiring Viewer finds that FPP's
address in your xLights setup; you can change it under **Manage → Test lights with FPP**.

Needs FPP 5.4 or newer. The Wiring Viewer and the FPP need to be on the same network.

## Update

In **Content Setup → Plugin Manager**, find **Wiring Viewer Display Testing** and click its update button. If there's no update
button, uninstall it and install it again with the steps above.

## How it works

It uses FPP's own **Test Start** and **Test Stop** commands (the same as **Status/Control → Display Testing**) on only the channels
the Wiring Viewer sends. While a show is playing it asks first: **Light it anyway** lights the prop on top of the show (the rest of the show keeps playing, but visitors see that prop in the test color until Stop or the one-minute auto-off), and **Cancel** leaves the show alone. It changes nothing else on your FPP. Nothing is sent anywhere
outside your FPPs.

You can also open it from FPP's **Status/Control** menu. Without a prop sent from the Wiring Viewer it only explains how to start a test.

## Good to know

- The channel numbers come from xLights. They match FPP when its outputs were set up from xLights with **FPP Connect**.
- Pixels with 4 channels (RGBW) are lit as plain channel ranges, so colors may look shifted on those.
- Props on serial (DMX) outputs don't have a Test button.
- Questions or problems: [open an issue](https://github.com/xLightsTools/fpp-wiring-test/issues).
