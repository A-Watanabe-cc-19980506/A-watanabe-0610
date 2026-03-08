#!/usr/bin/env python3
"""
carecon-inc/code-strategy-work リポジトリから指定単元の
講師レビューコメントを取得し reviews/{subject}.json に出力する

使い方:
    python fetch_lesson_reviews.py <subject>

例:
    python fetch_lesson_reviews.py laravel
    python fetch_lesson_reviews.py css
"""
import argparse
import json
import subprocess
import sys
from concurrent.futures import ThreadPoolExecutor
from pathlib import Path

REPO = "carecon-inc/code-strategy-work"
INSTRUCTORS = {"hirosuke0520", "ishida-carecon", "mo-san", "taguchishuichi", "maki10-engineer"}
MAX_WORKERS = 8

REVIEWS_DIR = Path(__file__).parent / "reviews"

SUBJECTS = {
    "html": {
        "prefix": "work_submit/HTML/",
        "search": "html"
    },
    "css": {
        "prefix": "work_submit/CSS/",
        "search": "css"
    },
    "javascript": {
        "prefix": "work_submit/Javascript/",
        "search": "javascript"
    },
    "mysql": {
        "prefix": "work_submit/MySQL/",
        "search": "mysql"
    },
    "php": {
        "prefix": "work_submit/PHP/src/",
        "search": "php"
    },
    "laravel": {
        "prefix": "work_submit/Laravel/src/",
        "search": "laravel"
    },
}


def parse_args():
    """コマンドライン引数をパースして返す。"""
    parser = argparse.ArgumentParser(description="講師レビューコメントを取得する")
    parser.add_argument(
        "subject",
        choices=SUBJECTS.keys(),
        help=f"対象単元 ({', '.join(SUBJECTS.keys())})",
    )
    return parser.parse_args()


def run(cmd):
    """サブプロセスでコマンドを実行し、標準出力を返す。"""
    r = subprocess.run(cmd, capture_output=True, text=True, check=False)
    if r.returncode != 0:
        print(f"警告: {r.stderr.strip()}", file=sys.stderr)
    return r.stdout


def strip_prefix(path, prefix):
    """path が prefix で始まる場合に prefix を除去して返す。"""
    return path[len(prefix):] if path.startswith(prefix) else path


def fetch_pr_data(num):
    """指定PRの本体データ（レビュー・コメント含む）を取得して返す。"""
    print(f"PR #{num} を取得中...", file=sys.stderr)
    return json.loads(run([
        "gh", "pr", "view", num,
        "--repo", REPO,
        "--json", "number,title,reviews,comments",
    ]))


def fetch_pr_inline(num):
    """指定PRのインラインレビューコメント一覧を取得して返す。"""
    return json.loads(run([
        "gh", "api", f"repos/{REPO}/pulls/{num}/comments",
        "--jq", "[.[] | {path: .path, line: .line, body: .body, user: .user.login}]",
    ]) or "[]")


def build_pr_result(*, pr_raw, inline_raw, prefix):
    """取得したPRデータを整形し、講師コメントがあれば結果dictを返す。なければNoneを返す。"""
    reviews = [
        {
            "author": r["author"]["login"],
            "body": r["body"]
        }
        for r in pr_raw["reviews"]
        if r["author"]["login"] in INSTRUCTORS and r["body"] != ""
    ]

    inline = [
        {
            "path": strip_prefix(c["path"], prefix),
            "line": c["line"],
            "body": c["body"],
            "user": c["user"]
        }
        for c in inline_raw
        if c["user"] in INSTRUCTORS
    ]

    comments = [
        {
            "author": c["author"]["login"],
            "body": c["body"]
        }
        for c in pr_raw["comments"]
        if c["author"]["login"] in INSTRUCTORS
    ]

    if reviews or inline or comments:
        return {
            "number": pr_raw["number"],
            "title": pr_raw["title"],
            "reviews": reviews,
            "inlineReviewComments": inline,
            "comments": comments,
        }
    return None


def main():
    """指定単元のPRレビューを取得してJSONファイルに出力する。"""
    args = parse_args()
    subject = args.subject
    config = SUBJECTS[subject]
    prefix = config["prefix"]
    search = config["search"]
    output = REVIEWS_DIR / f"{subject}.json"
    output.parent.mkdir(parents=True, exist_ok=True)

    numbers_raw = run([
        "gh", "pr", "list",
        "--repo", REPO,
        "--state", "all",
        "--search", f"{search} in:title draft:false",
        "--limit", "1000",
        "--json", "number",
        "--jq", ".[].number",
    ])
    numbers = [n for n in numbers_raw.strip().split("\n") if n]

    print(f"[{subject}] {len(numbers)} 件のPRを検出", file=sys.stderr)

    all_prs = []
    with ThreadPoolExecutor(max_workers=MAX_WORKERS) as executor:
        data_futures = {num: executor.submit(fetch_pr_data, num) for num in numbers}
        inline_futures = {num: executor.submit(fetch_pr_inline, num) for num in numbers}

    for num in numbers:
        result = build_pr_result(pr_raw=data_futures[num].result(), inline_raw=inline_futures[num].result(), prefix=prefix)
        if result:
            all_prs.append(result)

    all_prs.sort(key=lambda pr: pr["number"])

    with open(output, "w", encoding="utf-8") as f:
        json.dump(all_prs, f, ensure_ascii=False, indent=2)

    print(f"[{subject}] 完了: {len(all_prs)} 件 → {output}", file=sys.stderr)


if __name__ == "__main__":
    main()
