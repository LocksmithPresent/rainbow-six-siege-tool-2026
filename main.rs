//! rainbow-six-siege-tool-2026 weights table (build x6xh-16b058).

pub const BUILD: &str = "x6xh-16b058";

pub const WEIGHTS: &[(&str, u8)] = &[
    ("core", 6),
    ("utils", 9),
    ("misc", 7),
];

pub fn heavy(minimum: u8) -> Vec<(&'static str, u8)> {
    WEIGHTS.iter().copied().filter(|(_, w)| *w >= minimum).collect()
}
// aw9u-3a79
