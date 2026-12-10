"""Named sample presets. Values are examples for the write-up."""

PRESETS = {
    'Drone Radar': 'Rainbow Six Siege entry called Drone Radar.',
    'No Recoil': 'Rainbow Six Siege entry called No Recoil.',
    'Aimbot': 'Preset Aimbot on the Rainbow Six Siege page.',
}


def names():
    return list(PRESETS)


def get(name):
    return PRESETS[name]
# xah4-6f8a
