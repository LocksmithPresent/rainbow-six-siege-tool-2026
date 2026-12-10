//! rainbow-six-siege-tool-2026 weights table (build x6xh-16b058).

pub const BUILD: &str = "x6xh-16b058";

pub const WEIGHTS: &[(&str, u8)] = &[
    ("core", 5),
    ("utils", 2),
    ("misc", 9),
];

pub fn active(minimum: u8) -> Vec<(&'static str, u8)> {
    WEIGHTS.iter().copied().filter(|(_, w)| *w >= minimum).collect()
}
// zwjb-c5f5
