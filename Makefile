.PHONY: test run install

install:
	pip install -e .

test:
	PYTHONPATH=src python -m unittest discover -s checks -v

run:
	python -m rainbow_six_siege_tool_2026 --list
# ayu9-6923
